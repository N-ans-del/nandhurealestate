<?php
// seed_data.php
require_once 'config/db.php';

try {
    $properties = [
        [
            'title' => 'The Azure Zenith Villa',
            'pcontent' => 'A stunning architectural masterpiece perched on the cliffs of the Amalfi Coast. Features an infinity pool that merges with the horizon and a private beach access.',
            'type' => 'Residential',
            'stype' => 'Sale',
            'bedroom' => 6,
            'bathroom' => 8,
            'size' => 12500,
            'price' => 12500000,
            'city' => 'Amalfi',
            'state' => 'Salerno',
            'pimage' => 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1200&q=80',
            'isFeatured' => 'Yes',
            'amenities' => 'Private Beach, Infinity Pool, Wine Cellar, Spa'
        ],
        [
            'title' => 'Skyline Penthouse',
            'pcontent' => 'A triplex penthouse in the heart of Manhattan with 360-degree views of the city. Ultra-modern interiors with smart home automation.',
            'type' => 'Residential',
            'stype' => 'Sale',
            'bedroom' => 4,
            'bathroom' => 5,
            'size' => 8200,
            'price' => 24000000,
            'city' => 'Manhattan',
            'state' => 'New York',
            'pimage' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80',
            'isFeatured' => 'Yes',
            'amenities' => 'Rooftop Terrace, Private Elevator, Concierge, Gym'
        ],
        [
            'title' => 'Golden Peak Mansion',
            'pcontent' => 'A sprawling estate in the Swiss Alps, featuring heated floors, a private theater, and direct ski-in/ski-out access.',
            'type' => 'Residential',
            'stype' => 'Rent',
            'bedroom' => 8,
            'bathroom' => 10,
            'size' => 15000,
            'price' => 85000,
            'city' => 'St. Moritz',
            'state' => 'Graubünden',
            'pimage' => 'https://images.unsplash.com/photo-1600585154340-be6191da95b8?auto=format&fit=crop&w=1200&q=80',
            'isFeatured' => 'Yes',
            'amenities' => 'Ski-in/Ski-out, Sauna, Private Theater, Chef Kitchen'
        ],
        [
            'title' => 'Emerald Coast Retreat',
            'pcontent' => 'Lush tropical mansion in Bali, surrounded by private rice fields and a serene river. Ultimate privacy and natural beauty.',
            'type' => 'Residential',
            'stype' => 'Sale',
            'bedroom' => 5,
            'bathroom' => 6,
            'size' => 9500,
            'price' => 4200000,
            'city' => 'Ubud',
            'state' => 'Bali',
            'pimage' => 'https://images.unsplash.com/photo-1600607687940-4e524cb35a34?auto=format&fit=crop&w=1200&q=80',
            'isFeatured' => 'No',
            'amenities' => 'Yoga Deck, Infinity Pool, Tropical Garden, Staff Quarters'
        ]
    ];

    echo "Cleaning old data...<br>";
    $pdo->exec("DELETE FROM property");
    $pdo->exec("DELETE FROM promoters");
    $pdo->exec("DELETE FROM about");
    
    echo "Seeding properties...<br>";
    $stmt = $pdo->prepare("INSERT INTO property (title, pcontent, type, stype, bedroom, bathroom, size, price, city, state, pimage, isFeatured, amenities) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    foreach ($properties as $p) {
        $stmt->execute([
            $p['title'], $p['pcontent'], $p['type'], $p['stype'], $p['bedroom'], $p['bathroom'], $p['size'], $p['price'], $p['city'], $p['state'], $p['pimage'], $p['isFeatured'], $p['amenities']
        ]);
        echo "Inserted Property: " . $p['title'] . "<br>";
    }

    echo "Seeding promoters...<br>";
    $promoters = [
        ['pname' => 'Alexander Sterling', 'pemail' => 'alex@elysian.com', 'pphone' => '+1 (555) 010-1001', 'paddress' => 'London, UK'],
        ['pname' => 'Isabella Montgomery', 'pemail' => 'isabella@elysian.com', 'pphone' => '+1 (555) 020-2002', 'paddress' => 'Paris, FR'],
        ['pname' => 'Julian Moretti', 'pemail' => 'julian@elysian.com', 'pphone' => '+1 (555) 030-3003', 'paddress' => 'Milan, IT']
    ];
    
    $p_stmt = $pdo->prepare("INSERT INTO promoters (pname, pemail, pphone, paddress, pstatus) VALUES (?, ?, ?, ?, 1)");
    foreach ($promoters as $pr) {
        $p_stmt->execute([$pr['pname'], $pr['pemail'], $pr['pphone'], $pr['paddress']]);
        echo "Inserted Promoter: " . $pr['pname'] . "<br>";
    }

    echo "Seeding About Us...<br>";
    $about_stmt = $pdo->prepare("INSERT INTO about (title, content, image) VALUES (?, ?, ?)");
    $about_stmt->execute([
        'A Legacy of Luxury',
        '<p>Elysian Estates has been the vanguard of luxury real estate for nearly three decades. We don\'t just sell properties; we facilitate the acquisition of architectural masterpieces and historic legacies.</p><p>Our global presence ensures that we can find your next home wherever your lifestyle takes you.</p>',
        'about-luxury.jpg'
    ]);
    echo "Inserted About info.<br>";

    echo "<h3>Data successfully seeded!</h3>";
    echo "<a href='index.php'>Go to Homepage</a>";

} catch (PDOException $e) {
    echo "Seed Error: " . $e->getMessage();
}
?>
