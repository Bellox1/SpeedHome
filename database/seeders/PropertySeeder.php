<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have an owner to attach properties to
        $owner = User::where('email', 'jean@example.com')->first();
        
        if (!$owner) {
            $owner = User::create([
                'name' => 'Jean Propriétaire',
                'email' => 'jean@example.com',
                'password' => bcrypt('password'),
                'role' => 'owner',
                'phone' => '+229 97000000',
            ]);
        }

        // 1. Appartement de luxe (Published)
        Property::create([
            'user_id' => $owner->id,
            'title' => 'Appartement Haut Standing Fidjrossè',
            'description' => 'Magnifique appartement 3 pièces avec vue sur mer. Récemment rénové avec matériaux de qualité. Situé dans une zone sécurisée et calme.',
            'city' => 'Cotonou',
            'neighborhood' => 'Fidjrossè',
            'university_proximity' => null,
            'type' => 'appartement',
            'rooms' => 3, // 2 Chambres + 1 Salon
            'bedroom_count' => 2,
            'living_room_count' => 1,
            'bathroom_count' => 2,
            'kitchen_count' => 1,
            'bathroom_type' => 'privée',
            'has_garage' => true,
            'has_kitchen' => true,
            'has_terrace' => true,
            'is_furnished' => true,
            'monthly_rent' => 150000,
            'months_advance' => 6,
            'deposit_amount' => 50000,
            'public_price' => 165000,
            'status' => 'published',
        ]);

        // 2. Studio étudiant (Pending)
        Property::create([
            'user_id' => $owner->id,
            'title' => 'Studio Moderne pour Étudiant',
            'description' => 'Studio climatisé à 500m de l\'université. Idéal pour étudiant ou jeune travailleur.',
            'city' => 'Abomey-Calavi',
            'neighborhood' => 'Zogbadjè',
            'university_proximity' => 'UAC',
            'type' => 'studio',
            'rooms' => 1,
            'bedroom_count' => 1,
            'living_room_count' => 0,
            'bathroom_count' => 1,
            'kitchen_count' => 1,
            'bathroom_type' => 'privée',
            'has_garage' => false,
            'has_kitchen' => true,
            'has_terrace' => false,
            'is_furnished' => false,
            'monthly_rent' => 25000,
            'months_advance' => 3,
            'deposit_amount' => 10000,
            'public_price' => null, // Pas encore fixé par admin
            'status' => 'pending',
        ]);

        // 3. Chambre simple (Refused)
        Property::create([
            'user_id' => $owner->id,
            'title' => 'Chambre pas chère',
            'description' => 'Petite chambre, douche dehors.',
            'city' => 'Cotonou',
            'neighborhood' => 'Akpakpa',
            'university_proximity' => null,
            'type' => 'chambre',
            'rooms' => 1,
            'bedroom_count' => 1,
            'living_room_count' => 0,
            'bathroom_count' => 0,
            'kitchen_count' => 0,
            'bathroom_type' => 'partagée',
            'has_garage' => false,
            'has_kitchen' => false,
            'has_terrace' => false,
            'is_furnished' => false,
            'monthly_rent' => 8000,
            'months_advance' => 12,
            'deposit_amount' => 0,
            'public_price' => null,
            'status' => 'refused',
        ]);

        // 4. Grande Villa (Rented / Loué)
        Property::create([
            'user_id' => $owner->id,
            'title' => 'Villa avec Piscine à Haie Vive',
            'description' => 'Villa exceptionnelle pour expatriés ou familles nombreuses. Piscine, jardin, guérite.',
            'city' => 'Cotonou',
            'neighborhood' => 'Haie Vive',
            'university_proximity' => null,
            'type' => 'appartement', // On met appartement faute de type villa pour l'instant
            'rooms' => 6,
            'bedroom_count' => 4,
            'living_room_count' => 2,
            'bathroom_count' => 4,
            'kitchen_count' => 1,
            'bathroom_type' => 'privée',
            'has_garage' => true,
            'has_kitchen' => true,
            'has_terrace' => true,
            'is_furnished' => true,
            'monthly_rent' => 1200000,
            'months_advance' => 6,
            'deposit_amount' => 300000,
            'public_price' => 1250000,
            'status' => 'rented',
        ]);

        // 5. Entrée Coucher (Published)
        Property::create([
            'user_id' => $owner->id,
            'title' => 'Entrée Coucher Ventilé',
            'description' => 'Une chambre et un salon sanitaire. Eau et électricité comprises dans les charges.',
            'city' => 'Porto-Novo',
            'neighborhood' => 'Ouando',
            'university_proximity' => null,
            'type' => 'appartement',
            'rooms' => 2,
            'bedroom_count' => 1,
            'living_room_count' => 1,
            'bathroom_count' => 1,
            'kitchen_count' => 0, // Cuisine sur balcon peut-être
            'bathroom_type' => 'privée',
            'has_garage' => true,
            'has_kitchen' => false,
            'has_terrace' => true,
            'is_furnished' => false,
            'monthly_rent' => 35000,
            'months_advance' => 5,
            'deposit_amount' => 10000,
            'public_price' => 40000,
            'status' => 'published',
        ]);

        // 6. Chambre Salon (Reserved / Réservé)
        Property::create([
            'user_id' => $owner->id,
            'title' => '2 Chambres Salon Godomey',
            'description' => 'Appartement propre au 1er étage. Accès facile au goudron.',
            'city' => 'Abomey-Calavi',
            'neighborhood' => 'Godomey',
            'university_proximity' => 'UAC',
            'type' => 'appartement',
            'rooms' => 3,
            'bedroom_count' => 2,
            'living_room_count' => 1,
            'bathroom_count' => 2,
            'kitchen_count' => 1,
            'bathroom_type' => 'privée',
            'has_garage' => true,
            'has_kitchen' => true,
            'has_terrace' => true,
            'is_furnished' => false,
            'monthly_rent' => 60000,
            'months_advance' => 4,
            'deposit_amount' => 20000,
            'public_price' => 65000,
            'status' => 'reserved',
        ]);
        
        // 7. Boutique / Space Pro (Pending)
        Property::create([
            'user_id' => $owner->id,
            'title' => 'Boutique bord de route',
            'description' => 'Espace commercial idéal pour pharmacie ou prêt-à-porter.',
            'city' => 'Cotonou',
            'neighborhood' => 'Gbégamey',
            'university_proximity' => 'ENEAM',
            'type' => 'studio', // Usage détourné de studio pour l'exemple
            'rooms' => 1,
            'bedroom_count' => 0,
            'living_room_count' => 1,
            'bathroom_count' => 0,
            'kitchen_count' => 0,
            'bathroom_type' => 'partagée',
            'has_garage' => false,
            'has_kitchen' => false,
            'has_terrace' => true,
            'is_furnished' => false,
            'monthly_rent' => 100000,
            'months_advance' => 12,
            'deposit_amount' => 50000,
            'public_price' => 100000,
            'status' => 'pending',
        ]);
    }
}
