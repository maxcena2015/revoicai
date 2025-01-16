<?php

namespace App\Domain\KnowHow\Service;

use App\Domain\KnowHow\Model\RevoicPost;
use App\Domain\KnowHow\Model\RevoicPostCategory;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RevoicPostCategoryService
{
    /**
     * Get a validator for an incoming request.
     *
     * @param integer||null $id
     * @param string||null $type
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validator(array $data, $id, $type)
    {
        return Validator::make($data, [
            'name_en' => ['required', 'string', 'min:2', 'max:255', 'unique:revoic_post_categories,name_en,'.$id.',id,type,'.$type],
            'name_de' => ['required', 'string', 'min:2', 'max:255', 'unique:revoic_post_categories,name_de,'.$id.',id,type,'.$type],
            'type' => ['required', 'string', Rule::in(RevoicPost::$posts_types)],
            'parent_id' => ['exclude_if:parent_id,null', 'required', 'integer', 'exists:revoic_post_categories,id'],
            'icon' => ['nullable', 'string'],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @param integer||null $id
     * @param string||null $type
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorUpdateOrderCategories(array $data)
    {
        return Validator::make($data, [
            '*' => ['nullable', 'array'],
            '*.id' => ['required', 'integer', 'exists:revoic_post_categories,id'],
            '*.parent_id' => ['exclude_if:*.parent_id,null', 'required', 'integer', 'exists:revoic_post_categories,id'],
            '*.order' => ['required', 'integer', 'min:0'],
        ]);
    }

    /**
     * Validate and create a new Category.
     *
     * @param  string  $type
     * @return \App\Domain\KnowHow\Model\RevoicPostCategory
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $data, $type)
    {
        $validator = $this->validator($data, null, $type ?? null);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $category = RevoicPostCategory::create(array_merge($validator->validated(), [
            'order' => RevoicPostCategory::subCategories($type, $data['parent_id'])->get()->count(),
        ]));

        return $category;
    }

    /**
     * Validate and Update a Category.
     *
     * @return \App\Domain\KnowHow\Model\RevoicPostCategory
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(array $data, RevoicPostCategory $category)
    {
        $validator = $this->validator($data, $category->id, $category->type);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $category->update($validator->validated());

        return $category;
    }

    /**
     * Delete the given Category
     *
     * @return void
     */
    public function destroy(RevoicPostCategory $category)
    {
        RevoicPostCategory::subCategories($category->type, $category->id)->get()->map(function ($sub_category) use ($category) {
            $sub_category->update([
                'parent_id' => $category->parent_id,
            ]);
        });

        $category->delete();
    }

    /**
     * Validate and Update a Category.
     *
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function updateOrderCategories(array $data)
    {
        $validator = $this->validatorUpdateOrderCategories($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        foreach ($data as $item) {
            $category = RevoicPostCategory::find($item['id']);

            $category->update([
                'parent_id' => $item['parent_id'],
                'order' => $item['order'],
            ]);
        }
    }
}
