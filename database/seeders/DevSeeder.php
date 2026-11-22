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
 * Every sample user signs in with the password "password".
 * These always exist, to try each kind of person: the staff user staff@example.com,
 * and the attendees attendee@example.com (a guest) and sponsor@example.com, not checked in.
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

        $this->seedUser('Stefano Staff', 'staff@example.com', Role::Staff);
        Attendee::factory()->create(['first_name' => 'Paola', 'last_name' => 'Partecipante', 'email' => 'attendee@example.com']);
        Attendee::factory()->sponsor()->create(['first_name' => 'Sandro', 'last_name' => 'Sponsor', 'email' => 'sponsor@example.com']);

        $this->seedUser('Giulia Bianchi', 'giulia.bianchi@example.com', Role::Admin);
        $this->seedUser('Luca Ferrari', 'luca.ferrari@example.com', Role::Admin, mustChangePassword: true);

        $this->seedUser('Marco Rossi', 'marco.rossi@example.com', Role::Staff);
        $this->seedUser('Sara Romano', 'sara.romano@example.com', Role::Staff, mustChangePassword: true);

        foreach (['Francesca Colombo', 'Alessandro Ricci', 'Chiara Marino', 'Matteo Greco', 'Elena Bruno', 'Davide Gallo', 'Martina Conti', 'Simone De Luca', 'Valentina Costa', 'Andrea Fontana'] as $name) {
            $this->seedUser($name, str($name)->lower()->replace(' ', '.')->append('@example.com'), Role::Staff);
        }

        $staff = User::where('role', Role::Staff)->get();

        Attendee::factory(150)->create();
        Attendee::factory(10)->create(['allows_photos' => false]);
        Attendee::factory(30)->create(['allows_data_sharing' => false]);
        Attendee::factory(8)->sponsor()->create();
        Attendee::factory(5)->walkIn()->checkedIn($staff->random())->create();
        Attendee::factory(40)->sequence(fn () => ['checked_in_by' => $staff->random()->id])->checkedIn()->create();
    }

    private function seedUser(string $name, string $email, Role $role, bool $mustChangePassword = false): void
    {
        User::factory()->create([
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'must_change_password' => $mustChangePassword,
        ]);
    }
}
