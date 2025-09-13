<?php
// Load configuration
require_once 'config/config.php';
require_once 'config/database.php';

// Auto-load classes
spl_autoload_register(function($className) {
    $directories = [
        'lib/',
        'controllers/',
        'models/'
    ];
    
    foreach ($directories as $directory) {
        $file = $directory . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Initialize Language class
$language = new Language();

// Get current language
$currentLang = $language->getLanguage();

// Get property ID from URL
$propertyId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Sample properties data for testing
$sampleProperties = [
    1 => [
        'title' => 'Luxury Apartment in Beylikdüzü',
        'description' => 'Spacious and modern apartment with beautiful city views. Perfect for families looking for comfort and style.',
        'location' => 'Istanbul, Beylikdüzü',
        'price' => 250000,
        'area' => 120,
        'rooms' => 3,
        'bathrooms' => 2,
        'type' => 'apartment',
        'advantages' => ['Central location', 'Modern building', 'City views'],
        'facilities' => ['Swimming pool', 'Gym', 'Security', 'Parking'],
        'agent' => [
            'name' => 'Ahmet Yılmaz',
            'phone' => '+90 123 456 7890',
            'email' => 'ahmet@realestate.com',
            'qualifications' => 'Certified Real Estate Agent',
            'social' => ['facebook' => '#', 'instagram' => '#', 'twitter' => '#']
        ],
        'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'
    ],
    2 => [
        'title' => 'Luxury Villa in Sariyer',
        'description' => 'Magnificent villa with breathtaking Bosphorus views. Private garden and swimming pool.',
        'location' => 'Istanbul, Sariyer',
        'price' => 750000,
        'area' => 350,
        'rooms' => 5,
        'bathrooms' => 4,
        'type' => 'villa',
        'advantages' => ['Bosphorus view', 'Private garden', 'Swimming pool'],
        'facilities' => ['Jacuzzi', 'Fireplace', 'Garage', 'Home theater'],
        'agent' => [
            'name' => 'Mehmet Kaya',
            'phone' => '+90 987 654 3210',
            'email' => 'mehmet@realestate.com',
            'qualifications' => 'Senior Real Estate Consultant',
            'social' => ['facebook' => '#', 'instagram' => '#', 'linkedin' => '#']
        ],
        'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'
    ],
    3 => [
        'title' => 'Modern Apartment in Çankaya',
        'description' => 'Contemporary apartment in the heart of Ankara with easy access to all amenities.',
        'location' => 'Ankara, Çankaya',
        'price' => 350000,
        'area' => 150,
        'rooms' => 4,
        'bathrooms' => 2,
        'type' => 'apartment',
        'advantages' => ['City center', 'Modern design', 'Public transport'],
        'facilities' => ['Elevator', 'Security', 'Parking', 'Balcony'],
        'agent' => [
            'name' => 'Ayşe Demir',
            'phone' => '+90 555 444 3333',
            'email' => 'ayse@realestate.com',
            'qualifications' => 'Residential Property Specialist',
            'social' => ['facebook' => '#', 'instagram' => '#', 'twitter' => '#']
        ]
    ]
];

// Use sample data if no database connection or for testing
if ($propertyId > 0 && array_key_exists($propertyId, $sampleProperties)) {
    $property = (object) $sampleProperties[$propertyId];
    $images = [
        (object) ['image_path' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
        (object) ['image_path' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
        (object) ['image_path' => 'https://images.unsplash.com/photo-1574362848149-11496d93a7c7?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80']
    ];
} else {
    // Redirect to index if property not found
    header('Location: index.php');
    exit();
}

// Load header
require_once 'views/includes/header.php';
?>

<section class="property-details-section">
    <div class="container">
        <div class="property-details-content">
            <!-- Property Gallery -->
            <div class="property-gallery">
                <div class="main-image">
                    <img src="<?php echo $images[0]->image_path; ?>" 
                         alt="<?php echo $property->title; ?>" id="main-property-image"
                         onerror="this.src='https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'">
                </div>
                <div class="thumbnail-images">
                    <?php foreach ($images as $index => $image): ?>
                    <div class="thumbnail <?php echo $index === 0 ? 'active' : ''; ?>" 
                         data-image="<?php echo $image->image_path; ?>">
                        <img src="<?php echo $image->image_path; ?>" 
                             alt="Thumbnail <?php echo $index + 1; ?>"
                             onerror="this.src='https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'">
                    </div>
                    <?php endforeach; ?>
                    
                    <!-- Video thumbnail if available -->
                    <?php if (!empty($property->video_url)): ?>
                    <div class="thumbnail video-thumbnail" data-video="<?php echo $property->video_url; ?>">
                        <i class="fas fa-play"></i>
                        <span>Video Tour</span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Property Info -->
            <div class="property-info">
                <h1><?php echo $property->title; ?></h1>
                <p class="property-location"><i class="fas fa-map-marker-alt"></i> <?php echo $property->location; ?></p>
                
                <div class="property-price">$<?php echo number_format($property->price); ?></div>
                
                <div class="property-features">
                    <div class="feature">
                        <i class="fas fa-ruler-combined"></i>
                        <span><?php echo $property->area; ?> m²</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-bed"></i>
                        <span><?php echo $property->rooms; ?> Bedrooms</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-bath"></i>
                        <span><?php echo $property->bathrooms; ?> Bathrooms</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-building"></i>
                        <span><?php echo ucfirst($property->type); ?></span>
                    </div>
                </div>
                
                <div class="property-description">
                    <h3>Description</h3>
                    <p><?php echo $property->description; ?></p>
                </div>
                
                <div class="property-advantages">
                    <h3>Advantages</h3>
                    <ul>
                        <?php foreach ($property->advantages as $advantage): ?>
                        <li><i class="fas fa-check"></i> <?php echo $advantage; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="property-facilities">
                    <h3>Facilities</h3>
                    <ul>
                        <?php foreach ($property->facilities as $facility): ?>
                        <li><i class="fas fa-check"></i> <?php echo $facility; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            
            <!-- Agent Information -->
            <div class="agent-info">
                <h3>Contact Agent</h3>
                <div class="agent-card">
                    <div class="agent-image">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                             alt="<?php echo $property->agent['name']; ?>">
                    </div>
                    <div class="agent-details">
                        <h4><?php echo $property->agent['name']; ?></h4>
                        <p class="agent-qualifications"><?php echo $property->agent['qualifications']; ?></p>
                        <p class="agent-phone"><i class="fas fa-phone"></i> <?php echo $property->agent['phone']; ?></p>
                        <p class="agent-email"><i class="fas fa-envelope"></i> <?php echo $property->agent['email']; ?></p>
                        
                        <div class="agent-social">
                            <?php foreach ($property->agent['social'] as $platform => $url): ?>
                            <a href="<?php echo $url; ?>"><i class="fab fa-<?php echo $platform; ?>"></i></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="property-contact-form">
                <h3>Inquire About This Property</h3>
                <form id="property-inquiry-form">
                    <input type="hidden" name="property_id" value="<?php echo $propertyId; ?>">
                    <input type="hidden" name="agent_id" value="1">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <input type="text" name="name" placeholder="Your Name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Your Email" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <input type="tel" name="phone" placeholder="Your Phone">
                        </div>
                        <div class="form-group">
                            <input type="text" name="subject" placeholder="Subject" value="Inquiry about <?php echo $property->title; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn">Send Inquiry</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Video Modal -->
<div class="video-modal" id="video-modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <div class="video-container" id="video-container"></div>
    </div>
</div>

<!-- PDF Export Button -->
<div class="pdf-export">
    <button id="export-pdf" class="btn btn-outline">
        <i class="fas fa-file-pdf"></i> Export to PDF
    </button>
</div>

<!-- CSS for Property Details -->
<link rel="stylesheet" href="<?php echo BASE_URL; ?>views/css/property-details/desktop.css" media="screen and (min-width: 768px)">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>views/css/property-details/mobile.css" media="screen and (max-width: 767px)">

<!-- JavaScript for Property Details -->
<script src="<?php echo BASE_URL; ?>views/js/property-details/desktop.js"></script>
<script src="<?php echo BASE_URL; ?>views/js/property-details/mobile.js"></script>

<?php
// Load footer
require_once 'views/includes/footer.php';
?>