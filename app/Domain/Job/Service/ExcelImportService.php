<?php

namespace App\Domain\Job\Service;

use App\Domain\Job\Import\ExcelImport;
use App\Domain\Job\Model\Job;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class ExcelImportService
{
    /**
     * Get a validator for an incoming request.
     *
     * @param  \Illuminate\Http\UploadedFile|null  $file
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorUploadExcel($file)
    {
        return Validator::make(
            [
                'file' => $file,
                'extension' => strtolower($file?->getClientOriginalExtension()),
            ],
            [
                'file' => ['required'],
                'extension' => ['required', 'in:xlsx,xls'],
            ]);
    }

    /**
     * Validate and upload Excel file.
     *
     * @param  \Illuminate\Http\UploadedFile|null  $file
     * @return array
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function uploadExcel($file)
    {
        $validator = $this->validatorUploadExcel($file);

        if ($validator->fails()) {

            throw new ValidationException($validator);
        }

        $result = Excel::toCollection(new ExcelImport, $file)->flatten(1);

        $headings = $result->first()->filter();

        return [
            'headings' => $headings,
            'keys' => $headings->keys(),
            'items' => $result->skip(1)->values(),
        ];
    }

    /**
     * Store upload Excel file.
     *
     * @param  int  $job_id
     * @param  \Illuminate\Http\UploadedFile  $file
     * @return void
     */
    public function storeNotValidate($job_id, $file)
    {
        $file->storeAs(Job::STORAGE_DIR.$job_id, $file->getClientOriginalName(), Job::STORAGE_DISK);
    }

    /**
     * Download upload file Job.
     *
     * @param  \App\Domain\Job\Model\Job  $job
     * @return \Symfony\Component\HttpFoundation\StreamedResponse|bool
     */
    public function downloadImportedExcelFile($job)
    {
        $file_name = Job::STORAGE_DIR.$job->id.'/'.$job->file_name;

        return Storage::disk(Job::STORAGE_DISK)->exists($file_name)
            ? Storage::disk(Job::STORAGE_DISK)->download($file_name)
            : false;
    }

    /**
     * Delete file by Job.
     *
     * @param  int  $job_id
     * @param  string  $file_name
     * @return void
     */
    public function delete($job_id, $file_name)
    {
        Storage::disk(Job::STORAGE_DISK)->delete(Job::STORAGE_DIR.$job_id.'/'.$file_name);
    }
}
