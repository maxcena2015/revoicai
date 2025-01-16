<?php

namespace App\Domain\Job\Export;

use App\Domain\Job\Model\JobListing;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;

class ListingsExport implements FromCollection, WithHeadings, WithEvents, WithMapping, ShouldAutoSize, WithColumnWidths
{
    use Exportable;

    protected $jobListings;

    protected $listing_columns;

    protected $listing_column_position;

    private const SEPARATE_COLUMN_SYMBOL = '___';

    /**
     * @param  \Illumintae\support\Collection  $jobListings
     * @param  \App\Domain\Job\Model\OutputField[]  $output_fields
     */
    public function __construct($jobListings, $output_fields)
    {
        $this->jobListings = $jobListings;
        $this->listing_column_position = JobListing::LISTING_COLUMN_POSITION;
        $this->prepareListingColumns($output_fields);
    }

    /**
     * @param  \App\Domain\Job\Model\OutputField[]  $output_fields
     * @return void
     */
    protected function prepareListingColumns($output_fields)
    {
        $this->listing_columns = collect();

        foreach ($output_fields as $output_field) {
            if (
                $output_field->separate_column &&
                $output_field->is_array &&
                ($count_items = $this->jobListings->map(fn ($jobListing) => isset($jobListing->data[$output_field->key]) && (is_array($jobListing->data[$output_field->key]))
                    ? count($jobListing->data[$output_field->key])
                    : 1
                )->max()) > 1
            ) {
                $listing_columns = collect()->range(0, $count_items - 1)->mapWithKeys(fn ($index, $n) => [
                    $output_field->key.self::SEPARATE_COLUMN_SYMBOL.$n => $output_field->name,
                ]);
            } else {
                $listing_columns = collect([
                    $output_field->key => $output_field->name,
                ]);
            }

            $this->listing_columns = $this->listing_columns->merge($listing_columns);
        }
    }

    public function headings(): array
    {
        $default_headings_titles = [
            'Date',
            'Job name',
            'Output Format',
            //'Output Language',
            'Status',
            'Assigned to',
        ];

        return insertArrayToArray($default_headings_titles, $this->listing_columns->toArray(), $this->listing_column_position);
    }

    /**
     * @return \Illumintae\support\Collection
     */
    public function collection()
    {
        return $this->jobListings;
    }

    /**
     * @param  \App\Domain\Job\Model\JobListing  $jobListing
     */
    public function map($jobListing): array
    {
        $data = [
            dateLongFormat($jobListing->job->started_at, 'h'),
            $jobListing->job->name,
            $jobListing->job->type_name.' - '.stringFormat($jobListing->job?->prompt?->outputFormat?->name),
            $jobListing->job->output_lang_name,
            $jobListing->status_name,
            $jobListing->assignedUser?->name ?? '',
        ];

        $listing_column_data = $this->listing_columns->keys()->map(function ($key) use ($jobListing) {
            if ($jobListing) {
                $key_parts = explode(self::SEPARATE_COLUMN_SYMBOL, $key);
                $key_field = $key_parts[0];
                $key_index = $key_parts[1] ?? null;

                $value = $jobListing->data[$key_field] ?? '';
                if (! is_null($key_index) && is_array($value)) {
                    $indexed_value = $value[$key_index] ?? null;
                } else {
                    $indexed_value = $value;
                }
            }

            // formatting
            return is_array($indexed_value)
                ? implode(' ', stringFormat($indexed_value))
                : stringFormat($indexed_value);
        });

        return insertArrayToArray($data, $listing_column_data->toArray(), $this->listing_column_position);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getStyle('A1:AA1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                ]);
            },
        ];
    }

    public function columnWidths(): array
    {
        return array_fill_keys(range('A', chr(64 + count($this->headings()))), 20);
    }
}
