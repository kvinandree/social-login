<?php

namespace Database\Seeders;

use App\Models\Content;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 20 sample articles with membership access
        for ($i = 1; $i <= 20; $i++) {
            // Determine access level by index: first 3 = Beginner, up to 10 = Advance, rest = Royal
            if ($i <= 3) {
                $access = 'Beginner';
            } elseif ($i <= 10) {
                $access = 'Advance';
            } else {
                $access = 'Royal';
            }

            Content::create([
                'title' => "Article #{$i} - Introduction to Topic {$i}",
                'type' => 'article',
                'body' => "This is a sample article body for article #{$i}. Learn something useful about Topic {$i} here.",
                'membership_access' => $access,
            ]);
        }

        // 20 sample videos (YouTube links)
        $videoIds = [
            'dQw4w9WgXcQ','M7lc1UVf-VE','J---aiyznGQ','3JZ_D3ELwOQ','kXYiU_JCYtU',
            'e-ORhEE9VVg','9bZkp7q19f0','RgKAFK5djSk','60ItHLz5WEA','OPf0YbXqDm0',
            'YQHsXMglC9A','hT_nvWreIhg','uelHwf8o7_U','fJ9rUzIMcZQ','60H9sP8Jwzk',
            'kJQP7kiw5Fk','ktvTqknDobU','CevxZvSJLk8','60U0TrC0PFc','09R8_2nJtjg'
        ];

        foreach ($videoIds as $index => $id) {
            $i = $index + 1;

            if ($i <= 3) {
                $access = 'Beginner';
            } elseif ($i <= 10) {
                $access = 'Advance';
            } else {
                $access = 'Royal';
            }

            Content::create([
                'title' => "Video #" . $i . " - Sample Video",
                'type' => 'video',
                'url' => "https://www.youtube.com/watch?v={$id}",
                'membership_access' => $access,
            ]);
        }
    }
}
