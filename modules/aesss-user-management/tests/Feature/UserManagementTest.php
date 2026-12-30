<?php

namespace Tests\Feature;

use App\Mail\PasswordResetMail;
use App\Models\ParentProfile;
use App\Models\PasswordResetToken;
use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function parent(string $suffix = 'one'): User
    {
        $user = User::create([
            'ucaUsername' => $suffix, 'ucaEmail' => "$suffix@example.com",
            'ucaPassword' => Hash::make('Password123'), 'ucaStatus' => 'Active',
        ]);
        ParentProfile::create(['uacID' => $user->uacID, 'pName' => $suffix, 'pPhoneNumber' => '0123456789']);
        return $user;
    }

    private function staff(string $suffix = 'staff'): User
    {
        $user = $this->parent($suffix);
        StaffProfile::create(['uacID' => $user->uacID, 'sName' => $suffix]);
        return $user;
    }

    public function test_parent_registration_and_login(): void
    {
        $this->post(route('register.store'), [
            'account_type' => 'child', 'guardian_name' => 'Guardian',
            'guardian_email' => 'guardian@example.com', 'guardian_phone' => '0123456789',
            'child_name' => 'Child', 'child_dob' => now()->subYears(2)->toDateString(),
            'child_gender' => 'Female', 'username' => 'guardian',
            'password' => 'Password123', 'password_confirmation' => 'Password123', 'agree' => '1',
        ])->assertRedirect(route('login'))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('child', ['cName' => 'Child']);
        $this->post(route('login.attempt'), ['role' => 'parent', 'login' => 'guardian', 'password' => 'Password123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_invalid_login_and_inactive_account_cannot_sign_in(): void
    {
        $user = $this->parent();
        $this->post(route('login.attempt'), ['role' => 'parent', 'login' => 'one', 'password' => 'Wrong123'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
        $user->update(['ucaStatus' => 'Inactive']);
        $this->post(route('login.attempt'), ['role' => 'parent', 'login' => 'one', 'password' => 'Password123'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_parent_cannot_manage_staff_roles_or_another_child(): void
    {
        $parent = $this->parent();
        $other = $this->parent('other');
        $child = $other->parentProfile->children()->create([
            'cName' => 'Other child', 'cDateOfBirth' => now()->subYears(2), 'cGender' => 'Male',
        ]);
        $this->actingAs($parent)->withSession(['role' => 'parent'])
            ->get(route('staff.roles.index'))->assertRedirect(route('dashboard'));
        $this->get(route('children.show', $child->cID))->assertForbidden();
    }

    public function test_staff_can_assign_and_remove_access_without_deleting_parent(): void
    {
        $staff = $this->staff();
        $target = $this->parent('target');
        $this->actingAs($staff)->withSession(['role' => 'staff'])
            ->post(route('staff.roles.assign', $target->uacID))->assertSessionHas('success');
        $this->assertDatabaseHas('staff', ['uacID' => $target->uacID]);
        $this->delete(route('staff.roles.remove', $target->uacID))->assertSessionHas('success');
        $this->assertDatabaseMissing('staff', ['uacID' => $target->uacID]);
        $this->assertDatabaseHas('parent', ['uacID' => $target->uacID]);
        $this->delete(route('staff.roles.remove', $staff->uacID))->assertSessionHas('error');
        $this->assertDatabaseHas('staff', ['uacID' => $staff->uacID]);
    }

    public function test_password_reset_token_is_hashed_single_use_and_never_shown_to_requester(): void
    {
        $user = $this->parent();
        Mail::fake();
        $this->post(route('password.email'), ['email' => $user->ucaEmail])
            ->assertSessionHas('success')->assertSessionMissing('demo_link');
        $token = PasswordResetToken::generateToken($user);
        $this->assertDatabaseHas('password_reset_token', ['token' => hash('sha256', $token)]);
        $data = ['token' => $token, 'password' => 'NewPassword123', 'password_confirmation' => 'NewPassword123'];
        $this->post(route('password.update'), $data)->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('NewPassword123', $user->fresh()->ucaPassword));
        $this->post(route('password.update'), $data)->assertRedirect(route('password.forgot'));
    }

    public function test_reset_email_contains_a_working_link_to_the_configured_app(): void
    {
        config(['app.url' => 'http://localhost:8000']);
        Mail::fake();
        $user = $this->parent();
        $this->post(route('password.email'), ['email' => $user->ucaEmail])
            ->assertSessionHas('success')->assertSessionMissing('demo_link');
        $link = null;
        Mail::assertSent(PasswordResetMail::class, function (PasswordResetMail $mail) use ($user, &$link) {
            $link = $mail->resetUrl;
            return $mail->hasTo($user->ucaEmail);
        });
        $this->assertNotNull($link);
        $this->assertStringStartsWith('http://localhost:8000/reset-password/', $link);
        $this->assertStringContainsString('Reset password', (new PasswordResetMail($link))->render());
        $this->assertStringContainsString($link, view('mail.password-reset-text', ['resetUrl' => $link])->render());
        $this->get(parse_url($link, PHP_URL_PATH))->assertOk();
        $this->post(route('password.email'), ['email' => 'missing@example.com'])->assertSessionHas('success');
        Mail::assertSentCount(1);
    }

    public function test_staff_registration_requires_configured_invitation(): void
    {
        config(['aesss.staff_invitation_code' => 'test-invite']);
        $data = [
            'account_type' => 'staff', 'full_name' => 'Staff',
            'email' => 'staff@example.com', 'phone' => '0123456789',
            'organization' => 'NGO', 'invitation_code' => 'wrong',
            'password' => 'Password123', 'password_confirmation' => 'Password123',
        ];
        $this->post(route('register.store'), $data)->assertSessionHasErrors('invitation_code');
        $this->assertDatabaseMissing('user_account', ['ucaEmail' => 'staff@example.com']);
        $data['invitation_code'] = 'test-invite';
        $this->post(route('register.store'), $data)->assertRedirect(route('login'));
        $this->assertDatabaseHas('staff', ['sName' => 'Staff', 'sOrganization' => 'NGO']);
        $this->post(route('login.attempt'), ['role' => 'staff', 'login' => 'staff@example.com', 'password' => 'Password123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_parent_can_update_profile_and_password(): void
    {
        $user = $this->parent();
        $this->actingAs($user)->withSession(['role' => 'parent'])
            ->get(route('profile'))->assertOk();
        $this->put(route('profile.update'), [
            'name' => 'Updated', 'email' => 'updated@example.com', 'username' => 'updated',
            'phone' => '0123456789', 'address' => 'Test address',
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('parent', ['uacID' => $user->uacID, 'pName' => 'Updated']);
        $this->put(route('profile.password'), [
            'current_password' => 'wrong', 'password' => 'NewPassword123', 'password_confirmation' => 'NewPassword123',
        ])->assertSessionHasErrors('current_password');
        $this->put(route('profile.password'), [
            'current_password' => 'Password123', 'password' => 'NewPassword123', 'password_confirmation' => 'NewPassword123',
        ])->assertSessionHas('success');
        $this->assertTrue(Hash::check('NewPassword123', $user->fresh()->ucaPassword));
    }

    public function test_parent_child_profile_lifecycle(): void
    {
        $user = $this->parent();
        $this->actingAs($user)->withSession(['role' => 'parent']);
        $this->get(route('children.index'))->assertOk();
        $this->get(route('children.create'))->assertOk();
        $data = ['name' => 'Child', 'dob' => now()->subYears(2)->toDateString(), 'gender' => 'Female'];
        $this->post(route('children.store'), $data)->assertRedirect(route('children.index'));
        $child = $user->parentProfile->children()->firstOrFail();
        $this->get(route('children.show', $child->cID))->assertOk();
        $this->get(route('children.edit', $child->cID))->assertOk();
        $data['name'] = 'Updated child';
        $this->put(route('children.update', $child->cID), $data)->assertSessionHas('success');
        $this->assertDatabaseHas('child', ['cID' => $child->cID, 'cName' => 'Updated child']);
        $this->delete(route('children.destroy', $child->cID))->assertSessionHas('success');
        $this->assertDatabaseMissing('child', ['cID' => $child->cID]);
    }

    public function test_staff_management_pages_and_parent_lifecycle(): void
    {
        $staff = $this->staff();
        $this->actingAs($staff)->withSession(['role' => 'staff']);
        foreach (['profile', 'staff.parents.index', 'staff.parents.create', 'staff.children.index',
            'staff.children.create', 'staff.roles.index'] as $route) {
            $this->get(route($route))->assertOk();
        }
        $this->post(route('staff.parents.store'), [
            'name' => 'New Parent', 'email' => 'new@example.com', 'username' => 'newparent',
            'phone' => '0123456789', 'password' => 'Password123',
        ])->assertRedirect(route('staff.parents.index'));
        $parent = ParentProfile::where('pName', 'New Parent')->firstOrFail();
        $this->get(route('staff.parents.show', $parent->pID))->assertOk();
        $this->get(route('staff.parents.edit', $parent->pID))->assertOk();
        $this->get(route('staff.roles.remove.confirm', $staff->uacID))->assertOk();
    }

    public function test_staff_can_manage_child_and_update_parent(): void
    {
        $staff = $this->staff();
        $target = $this->parent('target');
        $parent = $target->parentProfile;
        $this->actingAs($staff)->withSession(['role' => 'staff']);
        $this->put(route('staff.parents.update', $parent->pID), [
            'name' => 'Updated Parent', 'email' => 'target@example.com', 'username' => 'target',
            'phone' => '0123456789', 'status' => 'Active',
        ])->assertSessionHas('success');
        $data = ['parent' => $parent->pID, 'name' => 'Child', 'dob' => now()->subYears(2)->toDateString(), 'gender' => 'Male'];
        $this->post(route('staff.children.store'), $data)->assertSessionHas('success');
        $child = $parent->children()->firstOrFail();
        $this->get(route('staff.children.show', $child->cID))->assertOk();
        $this->get(route('staff.children.edit', $child->cID))->assertOk();
        $data['name'] = 'Updated Child';
        $this->put(route('staff.children.update', $child->cID), $data)->assertSessionHas('success');
        $this->delete(route('staff.children.destroy', $child->cID))->assertSessionHas('success');
        $this->delete(route('staff.parents.destroy', $parent->pID))->assertSessionHas('success');
        $this->assertDatabaseMissing('user_account', ['uacID' => $target->uacID]);
    }

    public function test_staff_profile_and_inactive_session_access(): void
    {
        $staff = $this->staff();
        $this->actingAs($staff)->withSession(['role' => 'staff']);
        $this->put(route('profile.update'), [
            'name' => 'Updated Staff', 'email' => 'staff@example.com',
            'phone' => '0123456789', 'organization' => 'NGO',
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('staff', ['uacID' => $staff->uacID, 'sName' => 'Updated Staff']);
        $staff->update(['ucaStatus' => 'Inactive']);
        $this->get(route('profile'))->assertRedirect(route('login'));
    }

    public function test_duplicate_registration_and_expired_reset_are_rejected(): void
    {
        $user = $this->parent();
        config(['aesss.staff_invitation_code' => 'test-invite']);
        $this->post(route('register.store'), [
            'account_type' => 'staff', 'full_name' => 'Staff', 'email' => $user->ucaEmail,
            'phone' => '0123456789', 'organization' => 'NGO', 'invitation_code' => 'test-invite',
            'password' => 'Password123', 'password_confirmation' => 'Password123',
        ])->assertSessionHasErrors('email');
        $token = PasswordResetToken::generateToken($user);
        PasswordResetToken::where('uacID', $user->uacID)->update(['expiryDate' => now()->subMinute()]);
        $this->get(route('password.reset', $token))->assertRedirect(route('password.forgot'));
        $this->post(route('password.update'), [
            'token' => $token, 'password' => 'NewPassword123', 'password_confirmation' => 'NewPassword123',
        ])->assertRedirect(route('password.forgot'));
        $this->assertTrue(Hash::check('Password123', $user->fresh()->ucaPassword));
    }
}
