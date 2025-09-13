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

// Check if it's an AJAX request
$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
          strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

// Get current page from URL, default to 1
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;

// Set items per page
$itemsPerPage = 10;

// Calculate offset
$offset = ($currentPage - 1) * $itemsPerPage;

// Get total number of properties for sale
$db = new Database();
$db->query('SELECT COUNT(*) as total FROM properties WHERE purpose = "sale" AND type != "land"');
$totalProperties = $db->single()->total;

// Calculate total pages
$totalPages = ceil($totalProperties / $itemsPerPage);

// Ensure current page doesn't exceed total pages
if ($currentPage > $totalPages) {
    $currentPage = $totalPages;
    $offset = ($currentPage - 1) * $itemsPerPage;
}

// Get properties for sale for current page
$db->query('SELECT p.*, pt.title, pt.description, pi.image_path 
           FROM properties p 
           LEFT JOIN property_translations pt ON p.id = pt.property_id AND pt.language_code = :lang 
           LEFT JOIN property_images pi ON p.id = pi.property_id AND pi.is_main = TRUE 
           WHERE p.purpose = "sale" AND p.type != "land"
           ORDER BY p.created_at DESC 
           LIMIT :limit OFFSET :offset');
$db->bind(':lang', $currentLang);
$db->bind(':limit', $itemsPerPage);
$db->bind(':offset', $offset);
$properties = $db->resultSet();

// Sample images for fallback
$sampleImages = [
    'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
    'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
    'https://images.unsplash.com/photo-1574362848149-11496d93a7c7?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
    'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
    'https://images.unsplash.com/photo-1586448900407-7397af48d116?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
    'https://images.unsplash.com/photo-1568605114967-8130f3a36994?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
];

// If it's an AJAX request, return only the properties grid and pagination
if ($isAjax) {
    ob_start();
    ?>
    <div class="properties-grid" id="properties-sale-grid">
        <?php if (count($properties) > 0): ?>
            <?php foreach ($properties as $index => $property): 
                // Use sample image if no image from database
                $imageSrc = $property->image_path ? 
                    BASE_URL . $property->image_path : 
                    $sampleImages[$index % count($sampleImages)];
            ?>
            <div class="property-card">
                <div class="property-image">
                    <img src="<?php echo $imageSrc; ?>" alt="<?php echo $property->title; ?>" onerror="this.src='<?php echo $sampleImages[$index % count($sampleImages)]; ?>'">
                    <div class="property-type"><?php echo ucfirst($property->type); ?></div>
                    <div class="property-price">$<?php echo number_format($property->price); ?></div>
                </div>
                
                <div class="property-details">
                    <h3><?php echo $property->title; ?></h3>
                    <p class="property-location"><i class="fas fa-map-marker-alt"></i> <?php echo $property->location; ?></p>
                    
                    <div class="property-features">
                        <span><i class="fas fa-bed"></i> <?php echo $property->rooms; ?> Bedrooms</span>
                        <span><i class="fas fa-bath"></i> <?php echo $property->bathrooms; ?> Bathrooms</span>
                        <span><i class="fas fa-ruler-combined"></i> <?php echo $property->area; ?> m²</span>
                    </div>
                    
                    <a href="property-details.php?id=<?php echo $property->id; ?>" class="view-details-btn">View Details</a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-properties">
                <h3>No properties found</h3>
                <p>Try adjusting your filters to see more results.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="pagination">
        <!-- First Page -->
        <a href="?page=1" class="pagination-link<?php echo $currentPage == 1 ? ' disabled' : ''; ?>">
            <i class="fas fa-angle-double-left"></i>
        </a>
        
        <!-- Previous Page -->
        <a href="?page=<?php echo $currentPage - 1; ?>" class="pagination-link<?php echo $currentPage == 1 ? ' disabled' : ''; ?>">
            <i class="fas fa-angle-left"></i>
        </a>
        
        <!-- Page Numbers -->
        <?php
        // Calculate start and end of pagination links
        $startPage = max(1, min($currentPage - 2, $totalPages - 4));
        $endPage = min($totalPages, $startPage + 4);
        
        if ($startPage > 1) {
            echo '<span class="pagination-ellipsis">...</span>';
        }
        
        for ($i = $startPage; $i <= $endPage; $i++): 
        ?>
            <a href="?page=<?php echo $i; ?>" class="pagination-link<?php echo $i == $currentPage ? ' active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php 
        endfor;
        
        if ($endPage < $totalPages) {
            echo '<span class="pagination-ellipsis">...</span>';
        }
        ?>
        
        <!-- Next Page -->
        <a href="?page=<?php echo $currentPage + 1; ?>" class="pagination-link<?php echo $currentPage == $totalPages ? ' disabled' : ''; ?>">
            <i class="fas fa-angle-right"></i>
        </a>
        
        <!-- Last Page -->
        <a href="?page=<?php echo $totalPages; ?>" class="pagination-link<?php echo $currentPage == $totalPages ? ' disabled' : ''; ?>">
            <i class="fas fa-angle-double-right"></i>
        </a>
    </div>
    <?php endif; ?>
    
    <script>
    // Reinitialize any JavaScript needed for the new content
    initPropertiesListing();
    </script>
    <?php
    $content = ob_get_clean();
    echo $content;
    exit;
}

// Load header for non-AJAX requests
require_once 'views/includes/header.php';
?>

<section class="properties-listing-section">
    <div class="container">
        <h1 class="page-title">Properties for Sale</h1>
        <p class="page-subtitle">Showing <?php echo $offset + 1; ?> - <?php echo min($offset + $itemsPerPage, $totalProperties); ?> of <?php echo $totalProperties; ?> properties</p>
        
        <div class="listing-content">
            <aside class="filter-sidebar">
                <h3>Filter Properties</h3>
                <form class="filter-form" id="properties-filter-form">
                    <div class="filter-group">
                        <label for="property-type">Property Type</label>
                        <select id="property-type" name="type">
                            <option value="">Any Type</option>
                            <option value="apartment">Apartment</option>
                            <option value="villa">Villa</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="price-range">Price Range ($)</label>
                        <div class="range-slider">
                            <input type="range" id="price-range" name="price_range" min="0" max="1000000" step="10000" value="500000">
                            <div class="range-values">
                                <span>$0</span> - <span id="price-value">$500,000</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="filter-group">
                        <label for="location">Location</label>
                        <input type="text" id="location" name="location" placeholder="Enter location">
                    </div>
                    
                    <div class="filter-group">
                        <label for="rooms">Bedrooms</label>
                        <select id="rooms" name="rooms">
                            <option value="">Any</option>
                            <option value="1">1+</option>
                            <option value="2">2+</option>
                            <option value="3">3+</option>
                            <option value="4">4+</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="area-range">Area Range (m²)</label>
                        <div class="range-slider">
                            <input type="range" id="area-range" name="area_range" min="0" max="1000" step="10" value="300">
                            <div class="range-values">
                                <span>0</span> - <span id="area-value">300</span> m²
                            </div>
                        </div>
                    </div>
                    
                    <div class="filter-actions">
                        <button type="submit" class="btn">Apply Filters</button>
                        <button type="reset" class="btn btn-outline">Reset</button>
                    </div>
                </form>
            </aside>
            
            <main class="properties-grid-container">
                <div id="ajax-content">
                    <div class="properties-grid" id="properties-sale-grid">
                        <?php if (count($properties) > 0): ?>
                            <?php foreach ($properties as $index => $property): 
                                // Use sample image if no image from database
                                $imageSrc = $property->image_path ? 
                                    BASE_URL . $property->image_path : 
                                    $sampleImages[$index % count($sampleImages)];
                            ?>
                            <div class="property-card">
                                <div class="property-image">
                                    <img src="<?php echo $imageSrc; ?>" alt="<?php echo $property->title; ?>" onerror="this.src='<?php echo $sampleImages[$index % count($sampleImages)]; ?>'">
                                    <div class="property-type"><?php echo ucfirst($property->type); ?></div>
                                    <div class="property-price">$<?php echo number_format($property->price); ?></div>
                                </div>
                                
                                <div class="property-details">
                                    <h3><?php echo $property->title; ?></h3>
                                    <p class="property-location"><i class="fas fa-map-marker-alt"></i> <?php echo $property->location; ?></p>
                                    
                                    <div class="property-features">
                                        <span><i class="fas fa-bed"></i> <?php echo $property->rooms; ?> Bedrooms</span>
                                        <span><i class="fas fa-bath"></i> <?php echo $property->bathrooms; ?> Bathrooms</span>
                                        <span><i class="fas fa-ruler-combined"></i> <?php echo $property->area; ?> m²</span>
                                    </div>
                                    
                                    <a href="property-details.php?id=<?php echo $property->id; ?>" class="view-details-btn">View Details</a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="no-properties">
                                <h3>No properties found</h3>
                                <p>Try adjusting your filters to see more results.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <!-- First Page -->
                        <a href="?page=1" class="pagination-link<?php echo $currentPage == 1 ? ' disabled' : ''; ?>">
                            <i class="fas fa-angle-double-left"></i>
                        </a>
                        
                        <!-- Previous Page -->
                        <a href="?page=<?php echo $currentPage - 1; ?>" class="pagination-link<?php echo $currentPage == 1 ? ' disabled' : ''; ?>">
                            <i class="fas fa-angle-left"></i>
                        </a>
                        
                        <!-- Page Numbers -->
                        <?php
                        // Calculate start and end of pagination links
                        $startPage = max(1, min($currentPage - 2, $totalPages - 4));
                        $endPage = min($totalPages, $startPage + 4);
                        
                        if ($startPage > 1) {
                            echo '<span class="pagination-ellipsis">...</span>';
                        }
                        
                        for ($i = $startPage; $i <= $endPage; $i++): 
                        ?>
                            <a href="?page=<?php echo $i; ?>" class="pagination-link<?php echo $i == $currentPage ? ' active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php 
                        endfor;
                        
                        if ($endPage < $totalPages) {
                            echo '<span class="pagination-ellipsis">...</span>';
                        }
                        ?>
                        
                        <!-- Next Page -->
                        <a href="?page=<?php echo $currentPage + 1; ?>" class="pagination-link<?php echo $currentPage == $totalPages ? ' disabled' : ''; ?>">
                            <i class="fas fa-angle-right"></i>
                        </a>
                        
                        <!-- Last Page -->
                        <a href="?page=<?php echo $totalPages; ?>" class="pagination-link<?php echo $currentPage == $totalPages ? ' disabled' : ''; ?>">
                            <i class="fas fa-angle-double-right"></i>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
</section>

<!-- CSS for Properties Listing -->
<link rel="stylesheet" href="<?php echo BASE_URL; ?>views/css/properties-listing/desktop.css" media="screen and (min-width: 768px)">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>views/css/properties-listing/mobile.css" media="screen and (max-width: 767px)">

<!-- JavaScript for Properties Listing -->
<script src="<?php echo BASE_URL; ?>views/js/properties-listing/desktop.js"></script>
<script src="<?php echo BASE_URL; ?>views/js/properties-listing/mobile.js"></script>

<?php
// Load footer for non-AJAX requests
require_once 'views/includes/footer.php';
?>