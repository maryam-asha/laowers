<?php

namespace App\Observers;

use App\Models\Media;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\User;
use App\Traits\FileTrait;
use Illuminate\Support\Str;

class PostObserver
{
    use FileTrait;

    /**
     * Handle the User "created" event.
     */
    public function created(Post $post): void
    {
        $categories = \request()->categories;
        $media = \request()->media;
        $this->addPostCategories($post->id, $categories);
        $this->addPostMedia($post->id, $media);
    }


    private function addPostCategories($id, $categories)
    {
        foreach ($categories as $category) {
            PostCategory::create([
                'post_id' => $id,
                'category_id' => $category,
            ]);
        }
    }


    private function addPostMedia($id, $media)
    {
        $imageExt = ['jpeg', 'png', 'jpg', 'gif'];
        $path = 'Media/';
        foreach ($media as $file) {
            $ext = $file->getClientOriginalExtension();
            if (in_array($ext, $imageExt)) {
                $media_type = 'image';
            } else {
                $media_type = 'video';
            }
            Media::create([
                'post_id' => $id,
                'media_type' => $media_type,
                'media' => $this->uploadFile($file, $path)
            ]);
        }
    }

    /**
     * Handle the User "updated" event.
     */
    public function updating(Post $post): void
    {

        //

    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(Post $post): void
    {
        $post->PostCategories()->delete();
        $post_media = $post->Media;
        foreach ($post_media as $media) {
            $this->deleteFile($media->media);
        }
        $post_media->each->delete();
        $post->Comments()->delete();
        $image = Str::after($post->primary_image, '/storage/');
        $this->deleteFile($image);
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(Post $post): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(Post $post): void
    {
        //
    }


}
