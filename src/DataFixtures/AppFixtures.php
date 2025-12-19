<?php

namespace App\DataFixtures;

use App\Entity\Professional;
use App\Entity\Review;
use App\Entity\Specialty;
use App\Entity\User;
use App\Entity\QuoteRequest;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        // ═══════════════════════════════════════════════════
        // 1. SPÉCIALITÉS
        // ═══════════════════════════════════════════════════
        $specialties = [
            'Plomberie' => 'plomberie',
            'Électricité' => 'electricite',
            'Peinture' => 'peinture',
            'Menuiserie' => 'menuiserie',
            'Maçonnerie' => 'maconnerie',
        ];

        $specialtyObjects = [];
        foreach ($specialties as $name => $slug) {
            $specialty = new Specialty();
            $specialty->setName($name);
            $specialty->setSlug($slug);
            $manager->persist($specialty);
            $specialtyObjects[$slug] = $specialty;
        }

        // ═══════════════════════════════════════════════════
        // 2. UTILISATEURS PARTICULIERS
        // ═══════════════════════════════════════════════════
        $clients = [
            ['email' => 'jean.dupont@test.fr', 'name' => 'Jean Dupont', 'phone' => '0612345678'],
            ['email' => 'marie.martin@test.fr', 'name' => 'Marie Martin', 'phone' => '0623456789'],
            ['email' => 'pierre.bernard@test.fr', 'name' => 'Pierre Bernard', 'phone' => '0634567890'],
            ['email' => 'sophie.petit@test.fr', 'name' => 'Sophie Petit', 'phone' => '0645678901'],
            ['email' => 'lucas.robert@test.fr', 'name' => 'Lucas Robert', 'phone' => '0656789012'],
            ['email' => 'emma.richard@test.fr', 'name' => 'Emma Richard', 'phone' => '0667890123'],
        ];

        $clientObjects = [];
        foreach ($clients as $clientData) {
            $client = new User();
            $client->setEmail($clientData['email']);
            $client->setName($clientData['name']);
            $client->setPhone($clientData['phone']);
            $client->setPassword($this->passwordHasher->hashPassword($client, 'password'));
            $manager->persist($client);
            $clientObjects[] = $client;
        }

        // ═══════════════════════════════════════════════════
        // 3. PROFESSIONNELS (avec crédits variés)
        // ═══════════════════════════════════════════════════
        $professionals = [
            // PLOMBERIE
            ['email' => 'contact@martin-plomberie.fr', 'name' => 'Pierre Martin', 'company' => 'Martin Plomberie', 'specialties' => ['plomberie'], 'zip' => '75001', 'city' => 'Paris', 'zones' => ['75001', '75002', '75003', '75004', '75008'], 'description' => 'Expert en plomberie depuis 15 ans. Interventions rapides 7j/7.', 'credits' => 150],
            ['email' => 'contact@aqua-services.fr', 'name' => 'Michel Dubois', 'company' => 'Aqua Services', 'specialties' => ['plomberie'], 'zip' => '75010', 'city' => 'Paris', 'zones' => ['75010', '75011', '75012', '75019', '75020'], 'description' => 'Installation sanitaire et chauffage.', 'credits' => 75],

            // ÉLECTRICITÉ
            ['email' => 'contact@elec-pro.fr', 'name' => 'Sophie Bernard', 'company' => 'Elec Pro', 'specialties' => ['electricite'], 'zip' => '75010', 'city' => 'Paris', 'zones' => ['75010', '75011', '75012', '75018', '75019'], 'description' => 'Électricien certifié. Installation électrique et domotique.', 'credits' => 200],
            ['email' => 'info@voltec-services.fr', 'name' => 'Laurent Petit', 'company' => 'Voltec Services', 'specialties' => ['electricite'], 'zip' => '75013', 'city' => 'Paris', 'zones' => ['75013', '75014', '75005', '75006', '94000'], 'description' => 'Mise aux normes électriques.', 'credits' => 50],

            // PEINTURE
            ['email' => 'contact@peinture-excellence.fr', 'name' => 'Marc Dubois', 'company' => 'Peinture Excellence', 'specialties' => ['peinture'], 'zip' => '69001', 'city' => 'Lyon', 'zones' => ['69001', '69002', '69003', '69004', '69006'], 'description' => 'Peintre décorateur professionnel.', 'credits' => 125],

            // MENUISERIE
            ['email' => 'contact@bois-creation.fr', 'name' => 'Alain Mercier', 'company' => 'Bois Création', 'specialties' => ['menuiserie'], 'zip' => '75017', 'city' => 'Paris', 'zones' => ['75017', '75008', '75016', '92200', '92300'], 'description' => 'Menuisier ébéniste.', 'credits' => 100],

            // MAÇONNERIE
            ['email' => 'contact@maconnerie-prestige.fr', 'name' => 'Éric Bonnet', 'company' => 'Maçonnerie Prestige', 'specialties' => ['maconnerie'], 'zip' => '75005', 'city' => 'Paris', 'zones' => ['75005', '75006', '75013', '75014', '94200'], 'description' => 'Maçon professionnel.', 'credits' => 180],

            // MULTI-SPÉCIALITÉS
            ['email' => 'contact@multi-services.fr', 'name' => 'Guillaume Chevalier', 'company' => 'Multi Services', 'specialties' => ['plomberie', 'electricite'], 'zip' => '75018', 'city' => 'Paris', 'zones' => ['75018', '75009', '75010', '93400'], 'description' => 'Artisan polyvalent.', 'credits' => 25],
        ];

        $proObjects = [];
        foreach ($professionals as $index => $proData) {
            $proUser = new User();
            $proUser->setEmail($proData['email']);
            $proUser->setName($proData['name']);
            $proUser->setPhone('0698' . str_pad($index, 6, '0', STR_PAD_LEFT));
            $proUser->setPassword($this->passwordHasher->hashPassword($proUser, 'password'));
            $proUser->setRoles(['ROLE_PRO']);
            $manager->persist($proUser);

            $pro = new Professional();
            $pro->setUser($proUser);
            $pro->setCompanyName($proData['company']);
            $pro->setDescription($proData['description']);
            $pro->setZipCode($proData['zip']);
            $pro->setCity($proData['city']);
            $pro->setServiceZipCodes($proData['zones']);
            $pro->setCredits($proData['credits']); // Crédits variés
            $pro->setAddress(rand(1, 200) . ' rue de la ' . ['République', 'Liberté', 'Paix'][rand(0, 2)]);

            if (rand(0, 1)) {
                $pro->setSiret(rand(10000000000000, 99999999999999));
            }

            foreach ($proData['specialties'] as $specialtySlug) {
                $pro->addSpecialty($specialtyObjects[$specialtySlug]);
            }

            $manager->persist($pro);
            $proObjects[] = $pro;
        }

        // ═══════════════════════════════════════════════════
        // 4. DEMANDES DE DEVIS (TOUTES "available")
        // ═══════════════════════════════════════════════════
        $quoteDescriptions = [
            'plomberie' => [
                'Fuite d\'eau importante sous l\'évier de la cuisine',
                'Remplacement de chauffe-eau électrique défaillant',
                'Installation complète salle de bain (douche, lavabo, WC)',
            ],
            'electricite' => [
                'Panne électrique générale, disjoncteur qui saute',
                'Installation de prises supplémentaires dans le salon',
                'Mise aux normes tableau électrique ancien',
            ],
            'peinture' => [
                'Peinture complète appartement 3 pièces',
                'Rafraîchissement peinture salon et chambre',
            ],
            'menuiserie' => [
                'Remplacement 4 fenêtres double vitrage',
                'Pose parquet massif chêne dans salon 30m²',
            ],
            'maconnerie' => [
                'Création ouverture dans mur porteur',
                'Réparation fissures façade',
            ],
        ];

        $cities = [
            '75001' => 'Paris',
            '75010' => 'Paris',
            '75015' => 'Paris',
            '69001' => 'Lyon',
            '69003' => 'Lyon',
        ];

        $quoteObjects = [];
        for ($i = 0; $i < 30; $i++) {
            $specialtySlug = array_rand($quoteDescriptions);
            $specialty = $specialtyObjects[$specialtySlug];

            $descriptions = $quoteDescriptions[$specialtySlug];
            $description = $descriptions[array_rand($descriptions)];

            $zipCode = array_rand($cities);
            $city = $cities[$zipCode];

            $client = $clientObjects[array_rand($clientObjects)];

            $quote = new QuoteRequest();
            $quote->setUser($client);
            $quote->setSpecialty($specialty);
            $quote->setDescription($description);
            $quote->setZipCode($zipCode);
            $quote->setCity($city);
            $quote->setStatus('available'); // TOUS les leads sont disponibles pour la marketplace
            $quote->setCreatedAt(new \DateTimeImmutable('-' . rand(1, 30) . ' days'));

            $manager->persist($quote);
            $quoteObjects[] = $quote;
        }

        $manager->flush();

        echo "\n✅ Fixtures chargées avec succès (Modèle marketplace) !\n";
        echo "   - " . count($specialtyObjects) . " spécialités\n";
        echo "   - " . count($clientObjects) . " particuliers\n";
        echo "   - " . count($proObjects) . " professionnels (avec crédits)\n";
        echo "   - " . count($quoteObjects) . " leads disponibles\n";
        echo "   - Tous les leads sont 'available' dans la marketplace\n";
        echo "   - Les pros ont entre 25 et 200 crédits\n\n";
    }
}
