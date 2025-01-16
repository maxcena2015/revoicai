<?php

namespace App\Domain\Queue\Model;

use App\Domain\Queue\Batch\BatchRepository;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use HasFactory;

    protected $table = 'job_batches';

    public $incrementing = false;

    public $timestamps = false;

    /**
     * @return \Illuminate\Bus\Batch
     */
    public function toBatch()
    {
        return resolve(BatchRepository::class)->find($this->id);
    }
}
