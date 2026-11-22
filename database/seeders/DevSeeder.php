<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Attendee;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Fills the app with sample data for local development, on a fresh database:
 * `php artisan migrate:fresh --seed --seeder=DevSeeder`.
 * One user per role, to see what each one can do: the super-admin of ADMIN_EMAIL and ADMIN_PASSWORD in .env,
 * and admin@example.com and staff@example.com with the password "password".
 * The attendees attendee@example.com (a guest) and sponsor@example.com always exist, not checked in.
 */
class DevSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with sample data.
     */
    public function run(): void
    {
        // Sample users have a known password, so they must never reach production.
        if (app()->isProduction()) {
            throw new RuntimeException('DevSeeder seeds users with a known password and cannot run in production.');
        }

        // Italian sample data, like the real attendees of the event.
        config(['app.faker_locale' => 'it_IT']);

        $this->call(DatabaseSeeder::class);

        $this->seedUser('Alessia Admin', 'admin@example.com', Role::Admin);
        $staff = $this->seedUser('Stefano Staff', 'staff@example.com', Role::Staff);

        // One attendee of each kind: guest or sponsor, checked in or not, imported or walk-in;
        // then the refused consents, which change nothing else. Import the sample CSV for more.
        Attendee::factory()->create(['first_name' => 'Paola', 'last_name' => 'Partecipante', 'email' => 'attendee@example.com']);
        Attendee::factory()->sponsor()->create(['first_name' => 'Sandro', 'last_name' => 'Sponsor', 'email' => 'sponsor@example.com']);
        Attendee::factory()->checkedIn($staff)->create();
        Attendee::factory()->sponsor()->checkedIn($staff)->create();
        Attendee::factory()->walkIn()->create();
        Attendee::factory()->walkIn()->sponsor()->create();
        Attendee::factory()->walkIn()->checkedIn($staff)->create();
        Attendee::factory()->walkIn()->sponsor()->checkedIn($staff)->create();
        Attendee::factory()->create(['allows_photos' => false]);
        Attendee::factory()->create(['allows_data_sharing' => false]);
        Attendee::factory()->create(['allows_photos' => false, 'allows_data_sharing' => false]);
    }

    private function seedUser(string $name, string $email, Role $role): User
    {
        return User::factory()->create([
            'name' => $name,
            'email' => $email,
            'role' => $role,
        ]);
    }
}
