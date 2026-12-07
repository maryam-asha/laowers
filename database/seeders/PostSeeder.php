<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Location;
use App\Models\Media;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $damascus = Location::query()->where('name_en', 'Damascus')->value('id');
        $aleppo = Location::query()->where('name_en', 'Aleppo')->value('id');
        $newsId = Category::query()->where('name_en', 'News')->value('id');
        $eventsId = Category::query()->where('name_en', 'Events')->value('id');

        $posts = [
            [
                'location_id' => $damascus,
                'title_ar' => 'افتتاح الدورة التدريبية للمحامين الجدد',
                'title_en' => 'Opening of the new lawyers training course',
                'title_tr' => 'Yeni avukatlar eğitim kursunun açılışı',
                'short_description_ar' => 'دورة تدريبية مهنية للمحامين المقبولين حديثاً.',
                'short_description_en' => 'A professional training course for newly admitted lawyers.',
                'short_description_tr' => 'Yeni kabul edilen avukatlar için mesleki eğitim kursu.',
                'description_ar' => 'أطلقت نقابة المحامين دورة تدريبية شاملة تغطي أخلاقيات المهنة والإجراءات القضائية والترافع.',
                'description_en' => 'The Bar Association launched a comprehensive training course covering ethics, procedure, and advocacy.',
                'description_tr' => 'Barosu; meslek etiği, usul ve savunma konularını kapsayan kapsamlı bir eğitim başlattı.',
                'primary_image' => 'seed/posts/training.jpg',
                'url' => null,
                'open' => true,
                'categories' => array_filter([$newsId, $eventsId]),
                'media' => [
                    ['media_type' => 'image', 'media' => 'seed/posts/training-1.jpg'],
                ],
            ],
            [
                'location_id' => $aleppo,
                'title_ar' => 'بيان حول تطوير الخدمات الإلكترونية',
                'title_en' => 'Statement on electronic services development',
                'title_tr' => 'Elektronik hizmetlerin geliştirilmesi hakkında açıklama',
                'short_description_ar' => 'تحديث قنوات التسجيل والمتابعة للأعضاء.',
                'short_description_en' => 'Updating registration and follow-up channels for members.',
                'short_description_tr' => 'Üyeler için kayıt ve takip kanallarının güncellenmesi.',
                'description_ar' => 'تعمل النقابة على تحسين الخدمات الإلكترونية لتسهيل معاملات الأعضاء وتسريع الإجراءات الإدارية.',
                'description_en' => 'The Association is improving electronic services to simplify member transactions and speed up administration.',
                'description_tr' => 'Barosu, üye işlemlerini kolaylaştırmak ve idari süreçleri hızlandırmak için elektronik hizmetleri geliştiriyor.',
                'primary_image' => 'seed/posts/services.jpg',
                'url' => 'https://example.com/services',
                'open' => true,
                'categories' => array_filter([$newsId]),
                'media' => [
                    ['media_type' => 'image', 'media' => 'seed/posts/services-1.jpg'],
                ],
            ],
        ];

        foreach ($posts as $data) {
            $categories = $data['categories'];
            $mediaItems = $data['media'];
            unset($data['categories'], $data['media']);

            $post = Post::withoutEvents(function () use ($data) {
                return Post::query()->updateOrCreate(
                    ['title_en' => $data['title_en']],
                    $data
                );
            });

            foreach ($categories as $categoryId) {
                PostCategory::query()->firstOrCreate([
                    'post_id' => $post->id,
                    'category_id' => $categoryId,
                ]);
            }

            foreach ($mediaItems as $media) {
                Media::query()->firstOrCreate([
                    'post_id' => $post->id,
                    'media' => $media['media'],
                ], [
                    'media_type' => $media['media_type'],
                ]);
            }
        }
    }
}
