<?php

namespace App\Core;

use Illuminate\Database\Eloquent\Builder;

class QueryCollection
{
    /**
     * @var array
     */
    public $params;

    /**
     * @var Collection
     */
    public $data;

    /**
     * @param  array  $data
     * @param  callable|null  $collectionCallback
     */
    public function __construct(Builder $query, $data, $collectionCallback = null)
    {
        $this->params = array_merge([
            'field' => null,
            'orderBy' => 'asc',
            'page' => 1,
            'perPage' => config('revoic.paginate.perPage'),
            'total' => isset($data['groupBy']) ? $query->get()->count() : $query->count(),
        ], $data);

        $this->params['page'] = +$this->params['page'];

        $this->data = tap($query
            ->when($this->params['field'], function ($q) {
                $params_field = explode('.', $this->params['field']);

                if (count($params_field) == 4) {
                    return $q
                        ->select($params_field[0].'.*')
                        ->leftJoin($params_field[2], $params_field[2].'.id', '=', $params_field[0].'.'.$params_field[1])
                        ->orderBy($params_field[2].'.'.$params_field[3], $this->params['orderBy']);
                }

                return $q->orderBy($this->params['field'], $this->params['orderBy']);
            })
            ->limit($this->params['perPage'])
            ->offset($this->params['perPage'] * ($this->params['page'] - 1))
            ->get(), function ($collection) use ($collectionCallback) {
                if ($collectionCallback) {
                    $collectionCallback($collection);
                }
            });
    }
}
