<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Content;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminContentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_content()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post('/admin/contents', [
            'title' => 'New Article',
            'type' => 'article',
            'body' => 'Sample body',
            'membership_access' => 'Beginner',
        ]);

        $response->assertRedirect('/admin/contents');
        $this->assertDatabaseHas('contents', ['title' => 'New Article']);
    }

    public function test_admin_can_delete_content()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $content = Content::create(['title' => 'To Delete', 'type' => 'article', 'body' => 'x', 'membership_access' => 'Beginner']);

        $response = $this->actingAs($admin)->delete('/admin/contents/' . $content->id);

        $response->assertRedirect('/admin/contents');
        $this->assertDatabaseMissing('contents', ['title' => 'To Delete']);
    }
}
