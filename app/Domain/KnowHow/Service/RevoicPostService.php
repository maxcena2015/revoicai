<?php

namespace App\Domain\KnowHow\Service;

use App\Domain\KnowHow\Model\RevoicPost;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RevoicPostService
{
    /**
     * Get a validator for an incoming request.
     *
     * @param integer||null $id
     * @param  string  $type
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validator(array $data, $id, $type)
    {
        return Validator::make($data, [
            'title_en' => ['required', 'string', 'min:2', 'max:255', 'unique:revoic_posts,title_en,'.$id.',id,type,'.$type],
            'title_de' => ['required', 'string', 'min:2', 'max:255', 'unique:revoic_posts,title_de,'.$id.',id,type,'.$type],
            'category_id' => ['required', 'integer', 'exists:revoic_post_categories,id'],
            'type' => ['required', 'string', Rule::in(RevoicPost::$posts_types)],
            'is_published' => ['required', 'boolean'],
            'content_en' => ['required', 'string'],
            'content_de' => ['required', 'string'],
            'cover_file_en' => ['nullable', 'image', 'max:2500', 'mimes:jpg,png'], // max: 2500Kb
            'cover_file_de' => ['nullable', 'image', 'max:2500', 'mimes:jpg,png'], // max: 2500Kb
            'delete_cover_en' => ['nullable', 'boolean'],
            'delete_cover_de' => ['nullable', 'boolean'],
        ]);
    }

    /**
     * Validate and create a new Post.
     *
     * @param  string  $type
     * @return \App\Domain\KnowHow\Model\RevoicPost
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $data, $type)
    {
        $validator = $this->validator($data, null, $type ?? null);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $post = RevoicPost::create(array_merge(
            $validator->validated(), [
                'type' => $type,
                'create_user_id' => Auth::user()->id,
            ]
        ));

        $this->createOrUpdateCover($validator->validated(), $post);

        return $post;
    }

    /**
     * Validate and Update a Post.
     *
     * @return \App\Domain\KnowHow\Model\RevoicPost
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(array $data, RevoicPost $post)
    {
        $validator = $this->validator($data, $post->id, $post->type);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $post->update($validator->validated());

        $this->createOrUpdateCover($validator->validated(), $post);

        return $post;
    }

    /**
     * Delete the given Post
     *
     * @return void
     */
    public function destroy(RevoicPost $post)
    {
        $post->delete();
    }

    /**
     * @param  array  $data
     * @return bool
     */
    private function createOrUpdateCover($data, RevoicPost $post)
    {
        if (is_array(config('app.locales'))) {
            foreach (config('app.locales') as $locale) {
                $this->syncCover($data['cover_file_'.$locale], $data['delete_cover_'.$locale] ?? false, 'cover_path_'.$locale, $post);
            }
        }
    }

    /**
     * @param \Illuminate\Http\UploadedFile||null $file
     * @param  bool  $is_delete
     * @param  string  $column
     * @return void
     */
    private function syncCover($file, $is_delete, $column, RevoicPost $post)
    {
        if (! empty($file)) {
            // Update cover image
            if ($cover_path = $this->storeCover($post->id, $file)) {
                $previous_cover_path = $post->$column;

                $post->update([
                    $column => $cover_path,
                ]);

                if (! empty($previous_cover_path)) {
                    // Delete cover image
                    $this->deleteCover($previous_cover_path);
                }
            }
        } elseif ($is_delete && ! empty($post->$column)) {
            // Delete cover image
            if ($this->deleteCover($post->$column)) {
                $post->update([
                    $column => null,
                ]);
            }
        }
    }

    /**
     * Store upload Cover image.
     *
     * @param  int  $post_id
     * @param  \Illuminate\Http\UploadedFile  $file
     * @return boolean||string
     */
    private function storeCover($post_id, $file)
    {
        return $file->storePublicly(RevoicPost::STORAGE_DIR.$post_id, ['disk' => RevoicPost::STORAGE_DISK]);
    }

    /**
     * Delete Cover image by post.
     *
     * @param  string  $path
     * @return bool
     */
    private function deleteCover($path)
    {
        return Storage::disk(RevoicPost::STORAGE_DISK)->delete($path);
    }
}
