<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get a Quote | National Carpet Fitters</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container header-container">
            <div class="logo">
                <i class="fas fa-rug logo-icon"></i>
                <h1>National Carpet Fitters</h1>
            </div>
            <button class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </button>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="quote.php" class="btn">Get Quote</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Get a Quote</h1>
            <div class="breadcrumb">
                <a href="index.php">Home</a>
                <span>/</span>
                <span>Get a Quote</span>
            </div>
        </div>
    </section>

    <!-- Quote Calculator -->
    <section class="quote-calculator">
        <div class="container">
            <div class="calculator-container">
                <div class="calculator-header">
                    <h2>Instant Quote Calculator</h2>
                    <p>Get an accurate estimate for your flooring project in seconds</p>
                    
                    <div class="unit-toggle-container">
                        <span class="unit-toggle-label">Measure in:</span>
                        <div class="unit-toggle">
                            <button class="unit-btn active" data-unit="feet">
                                <i class="fas fa-ruler"></i> Square Feet
                            </button>
                            <button class="unit-btn" data-unit="meters">
                                <i class="fas fa-ruler-combined"></i> Square Meters
                            </button>
                        </div>
                    </div>
                </div>

                <div class="calculator-form">
                    <!-- Flooring Type Selection -->
                    <div class="form-section">
                        <h3><i class="fas fa-layer-group"></i> Select Flooring Type</h3>
                        <div class="flooring-categories">
                            <!-- Carpets Category -->
                            <div class="flooring-category" data-category="carpet">
                                <div class="category-header">
                                    <h4 class="category-title">
                                        <i class="fas fa-rug" style="margin-right: 10px; color: var(--secondary);"></i>
                                        Carpets
                                    </h4>
                                    <i class="fas fa-chevron-down category-icon"></i>
                                </div>
                                <div class="category-content">
                                    <div class="flooring-options" id="carpetOptions">
                                        <!-- Options populated by JavaScript -->
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Hardwood & Laminate Category -->
                            <div class="flooring-category" data-category="hardwood">
                                <div class="category-header">
                                    <h4 class="category-title">
                                        <i class="fas fa-tree" style="margin-right: 10px; color: var(--secondary);"></i>
                                        Hardwood & Laminate
                                    </h4>
                                    <i class="fas fa-chevron-down category-icon"></i>
                                </div>
                                <div class="category-content">
                                    <div class="flooring-options" id="hardwoodOptions">
                                        <!-- Options populated by JavaScript -->
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Luxury Flooring Category -->
                            <div class="flooring-category" data-category="luxury">
                                <div class="category-header">
                                    <h4 class="category-title">
                                        <i class="fas fa-crown" style="margin-right: 10px; color: var(--secondary);"></i>
                                        Luxury Flooring
                                    </h4>
                                    <i class="fas fa-chevron-down category-icon"></i>
                                </div>
                                <div class="category-content">
                                    <div class="flooring-options" id="luxuryOptions">
                                        <!-- Options populated by JavaScript -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Room Dimensions -->
                    <div class="form-section">
                        <h3><i class="fas fa-calculator"></i> Room Dimensions</h3>
                        <div class="dimension-inputs-grid">
                            <div class="dimension-input">
                                <label for="roomLength">Length</label>
                                <div class="dimension-input-wrapper">
                                    <input type="number" id="roomLength" min="1" step="0.1" placeholder="0.0">
                                    <span class="dimension-unit">ft</span>
                                </div>
                            </div>
                            <div class="dimension-input">
                                <label for="roomWidth">Width</label>
                                <div class="dimension-input-wrapper">
                                    <input type="number" id="roomWidth" min="1" step="0.1" placeholder="0.0">
                                    <span class="dimension-unit">ft</span>
                                </div>
                            </div>
                        </div>
                        <div class="area-display">
                            <h4>Total Area</h4>
                            <div class="area-value">0.00</div>
                            <div class="area-unit">square feet</div>
                        </div>
                    </div>

                    <!-- Additional Services -->
                    <div class="form-section">
                        <h3><i class="fas fa-tools"></i> Additional Services</h3>
                        <div class="additional-options-grid" id="additionalOptions">
                            <!-- Options populated by JavaScript -->
                        </div>
                    </div>

                    <!-- Quote Summary -->
                    <div class="form-section">
                        <h3><i class="fas fa-receipt"></i> Your Quote Summary</h3>
                        <div class="quote-summary">
                            <div class="quote-items">
                                <div class="quote-item">
                                    <span class="quote-item-label">Flooring Material</span>
                                    <span class="quote-item-value" id="materialCost">£0.00</span>
                                </div>
                                <div class="quote-item">
                                    <span class="quote-item-label">Installation Labor</span>
                                    <span class="quote-item-value" id="laborCost">£0.00</span>
                                </div>
                                <div class="quote-item" id="additionalServicesItem" style="display: none;">
                                    <span class="quote-item-label">Additional Services</span>
                                    <span class="quote-item-value" id="additionalCost">£0.00</span>
                                </div>
                            </div>
                            
                            <div class="quote-total">
                                <span>Total Estimate</span>
                                <span id="totalCost">£0.00</span>
                            </div>
                            <div class="quote-note">
                                * This is an estimate. Final quote may vary based on site conditions.
                            </div>
                        </div>
                        
                        <div class="quote-actions">
                            <button class="btn btn-outline" id="resetQuote">
                                <i class="fas fa-redo"></i> Reset
                            </button>
                            <button class="btn btn-secondary" id="requestQuote">
                                <i class="fas fa-paper-plane"></i> Request Detailed Quote
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Indicators -->
    <section class="why-choose-us">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose National Carpet Fitters?</h2>
                <p>Trusted by thousands of homeowners and businesses across the UK</p>
            </div>
            <div class="features">
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-pound-sign"></i>
                    </div>
                    <h3>Price Match Guarantee</h3>
                    <p>We'll match any genuine like-for-like quote from competitors.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Next Day Service</h3>
                    <p>Emergency fitting services available with next day installation.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3>10 Year Guarantee</h3>
                    <p>All our work comes with a comprehensive 10-year installation guarantee.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3>Flexible Scheduling</h3>
                    <p>Evening and weekend appointments available at no extra cost.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include('footer.html'); ?>

    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-menu-btn').addEventListener('click', function() {
            document.querySelector('nav').classList.toggle('active');
        });

        // Quote Calculator JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            // Professional pricing configuration based on industry standards
            const pricingConfig = {
                flooringTypes: [
                    // Carpets
                    {
                        id: 'economy-carpet',
                        name: 'Economy Carpet',
                        category: 'carpet',
                        description: 'Basic synthetic carpet, perfect for rentals',
                        features: ['Durable', 'Easy Clean', 'Budget Friendly'],
                        materialCostPerUnit: 6.50,
                        laborCostPerUnit: 4.50,
                        wasteFactor: 1.10
                    },
                    {
                        id: 'standard-carpet',
                        name: 'Standard Carpet',
                        category: 'carpet',
                        description: 'Quality wool blend for everyday comfort',
                        features: ['Soft Feel', 'Stain Resistant', '5-Year Warranty'],
                        materialCostPerUnit: 12.50,
                        laborCostPerUnit: 5.25,
                        wasteFactor: 1.10
                    },
                    {
                        id: 'premium-carpet',
                        name: 'Premium Carpet',
                        category: 'carpet',
                        description: 'Luxury wool carpet with superior comfort',
                        features: ['Extra Soft', 'Premium Wool', '10-Year Warranty'],
                        materialCostPerUnit: 22.50,
                        laborCostPerUnit: 6.50,
                        wasteFactor: 1.10
                    },
                    
                    // Hardwood & Laminate
                    {
                        id: 'laminate',
                        name: 'Laminate Flooring',
                        category: 'hardwood',
                        description: 'Durable laminate with wood effect finish',
                        features: ['Scratch Resistant', 'Easy Maintenance', 'Water Resistant'],
                        materialCostPerUnit: 15.50,
                        laborCostPerUnit: 8.50,
                        wasteFactor: 1.07
                    },
                    {
                        id: 'engineered-wood',
                        name: 'Engineered Wood',
                        category: 'hardwood',
                        description: 'Real wood surface with stable core',
                        features: ['Real Wood', 'Stable', 'Can Be Refinished'],
                        materialCostPerUnit: 28.50,
                        laborCostPerUnit: 12.50,
                        wasteFactor: 1.07
                    },
                    {
                        id: 'solid-hardwood',
                        name: 'Solid Hardwood',
                        category: 'hardwood',
                        description: 'Premium solid wood flooring',
                        features: ['100% Solid Wood', 'Lifetime Investment', 'Can Refinish Multiple Times'],
                        materialCostPerUnit: 42.50,
                        laborCostPerUnit: 15.75,
                        wasteFactor: 1.07
                    },
                    
                    // Luxury Flooring
                    {
                        id: 'luxury-vinyl',
                        name: 'Luxury Vinyl Tile',
                        category: 'luxury',
                        description: 'Waterproof luxury vinyl with realistic textures',
                        features: ['100% Waterproof', 'Realistic Textures', 'Commercial Grade'],
                        materialCostPerUnit: 25.50,
                        laborCostPerUnit: 9.99,
                        wasteFactor: 1.07
                    },
                    {
                        id: 'bamboo',
                        name: 'Bamboo Flooring',
                        category: 'luxury',
                        description: 'Eco-friendly bamboo with modern appeal',
                        features: ['Eco Friendly', 'Extremely Durable', 'Modern Look'],
                        materialCostPerUnit: 35.50,
                        laborCostPerUnit: 11.50,
                        wasteFactor: 1.07
                    },
                    {
                        id: 'designer-carpet',
                        name: 'Designer Carpet',
                        category: 'luxury',
                        description: 'Bespoke designer carpets and patterns',
                        features: ['Custom Designs', 'Premium Materials', 'Luxury Feel'],
                        materialCostPerUnit: 52.50,
                        laborCostPerUnit: 18.50,
                        wasteFactor: 1.10
                    }
                ],
                
                additionalServices: [
                    {
                        id: 'underlay',
                        name: 'Premium Underlay',
                        description: 'High-quality underlay for extra comfort and insulation',
                        icon: 'fas fa-layer-group',
                        materialCost: 3.50,
                        laborCost: 1.50,
                        type: 'perUnit'
                    },
                    {
                        id: 'furniture',
                        name: 'Furniture Moving',
                        description: 'Professional moving and replacement of furniture',
                        icon: 'fas fa-couch',
                        materialCost: 0,
                        laborCost: 65.00,
                        type: 'fixed'
                    },
                    {
                        id: 'disposal',
                        name: 'Old Flooring Disposal',
                        description: 'Environmentally responsible disposal of old flooring',
                        icon: 'fas fa-trash-alt',
                        materialCost: 15.00,
                        laborCost: 30.00,
                        type: 'fixed'
                    },
                    {
                        id: 'stairs',
                        name: 'Staircase Fitting',
                        description: 'Expert staircase installation and finishing',
                        icon: 'fas fa-stairs',
                        materialCost: 0,
                        laborCost: 45.00,
                        type: 'perStair'
                    },
                    {
                        id: 'thresholds',
                        name: 'Transition Strips',
                        description: 'Professional transition strips between rooms',
                        icon: 'fas fa-border-style',
                        materialCost: 12.00,
                        laborCost: 13.00,
                        type: 'fixed'
                    }
                ],
                
                conversionFactor: 10.7639
            };

            // State management
            let currentState = {
                unit: 'feet',
                selectedFlooring: null,
                roomLength: 0,
                roomWidth: 0,
                additionalServices: {},
                stairs: 0
            };

            // DOM Elements
            const unitButtons = document.querySelectorAll('.unit-btn');
            const unitLabels = document.querySelectorAll('.dimension-unit');
            const areaUnit = document.querySelector('.area-unit');
            const roomLengthInput = document.getElementById('roomLength');
            const roomWidthInput = document.getElementById('roomWidth');
            const areaValue = document.querySelector('.area-value');
            const carpetOptionsContainer = document.getElementById('carpetOptions');
            const hardwoodOptionsContainer = document.getElementById('hardwoodOptions');
            const luxuryOptionsContainer = document.getElementById('luxuryOptions');
            const additionalOptionsContainer = document.getElementById('additionalOptions');
            
            // Quote summary elements
            const materialCostElement = document.getElementById('materialCost');
            const laborCostElement = document.getElementById('laborCost');
            const additionalCostElement = document.getElementById('additionalCost');
            const totalCostElement = document.getElementById('totalCost');
            const resetButton = document.getElementById('resetQuote');
            const requestButton = document.getElementById('requestQuote');

            // Initialize the calculator
            function initCalculator() {
                renderFlooringOptions();
                renderAdditionalOptions();
                setupEventListeners();
                initCategoryDropdowns();
                updateQuote();
            }

            // Dropdown functionality for flooring categories - ALL START CLOSED
            function initCategoryDropdowns() {
                const categoryHeaders = document.querySelectorAll('.category-header');
                
                categoryHeaders.forEach(header => {
                    header.addEventListener('click', function() {
                        const category = this.parentElement;
                        const isActive = category.classList.contains('active');
                        
                        // Close all categories first
                        document.querySelectorAll('.flooring-category').forEach(cat => {
                            cat.classList.remove('active');
                        });
                        
                        // If the clicked category wasn't active, open it
                        if (!isActive) {
                            category.classList.add('active');
                        }
                    });
                });
                
                // All categories start closed by default
                // Remove the line below if you want first category to open
                // document.querySelector('.flooring-category').classList.add('active');
            }

            // Auto-open category when selecting flooring
            function autoOpenCategory(flooringId) {
                const flooring = pricingConfig.flooringTypes.find(f => f.id === flooringId);
                if (flooring) {
                    // Close all categories
                    document.querySelectorAll('.flooring-category').forEach(cat => {
                        cat.classList.remove('active');
                    });
                    
                    // Open the category that contains this flooring
                    const categoryElement = document.querySelector(`.flooring-category[data-category="${flooring.category}"]`);
                    if (categoryElement) {
                        categoryElement.classList.add('active');
                        
                        // Scroll to the category smoothly
                        categoryElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                }
            }

            // Render flooring options by category
            function renderFlooringOptions() {
                carpetOptionsContainer.innerHTML = '';
                hardwoodOptionsContainer.innerHTML = '';
                luxuryOptionsContainer.innerHTML = '';
                
                pricingConfig.flooringTypes.forEach(flooring => {
                    const materialCostPerUnit = currentState.unit === 'feet' ? 
                        flooring.materialCostPerUnit : 
                        flooring.materialCostPerUnit * pricingConfig.conversionFactor;
                    
                    const laborCostPerUnit = currentState.unit === 'feet' ? 
                        flooring.laborCostPerUnit : 
                        flooring.laborCostPerUnit * pricingConfig.conversionFactor;
                    
                    const totalCostPerUnit = materialCostPerUnit + laborCostPerUnit;
                    
                    const optionElement = createFlooringOption(flooring, totalCostPerUnit, materialCostPerUnit, laborCostPerUnit);
                    
                    switch(flooring.category) {
                        case 'carpet':
                            carpetOptionsContainer.appendChild(optionElement);
                            break;
                        case 'hardwood':
                            hardwoodOptionsContainer.appendChild(optionElement);
                            break;
                        case 'luxury':
                            luxuryOptionsContainer.appendChild(optionElement);
                            break;
                    }
                });
            }

            // Create flooring option element
            function createFlooringOption(flooring, totalCostPerUnit, materialCostPerUnit, laborCostPerUnit) {
                const optionElement = document.createElement('div');
                optionElement.className = 'flooring-option';
                optionElement.dataset.id = flooring.id;
                
                const isSelected = currentState.selectedFlooring === flooring.id;
                const selectedBadge = isSelected ? '<div class="selected-badge">SELECTED</div>' : '';
                
                optionElement.innerHTML = `
                    ${selectedBadge}
                    <div class="flooring-header">
                        <div class="flooring-info">
                            <div class="flooring-name">${flooring.name}</div>
                            <div class="flooring-description">${flooring.description}</div>
                        </div>
                        <div class="flooring-price">
                            <div class="price-main">£${totalCostPerUnit.toFixed(2)}</div>
                            <div class="price-unit">per sq ${currentState.unit === 'feet' ? 'ft' : 'm'}</div>
                            <div class="price-breakdown" style="font-size: 0.75rem; margin-top: 5px; opacity: 0.8;">
                                (£${materialCostPerUnit.toFixed(2)} material + £${laborCostPerUnit.toFixed(2)} labor)
                            </div>
                        </div>
                    </div>
                    <div class="flooring-features">
                        ${flooring.features.map(feature => `<span class="feature-tag">${feature}</span>`).join('')}
                    </div>
                `;
                
                optionElement.addEventListener('click', () => selectFlooring(flooring.id));
                if (isSelected) {
                    optionElement.classList.add('selected');
                }
                
                return optionElement;
            }

            // Render additional options
            function renderAdditionalOptions() {
                additionalOptionsContainer.innerHTML = '';
                
                pricingConfig.additionalServices.forEach(service => {
                    const isSelected = currentState.additionalServices[service.id];
                    const totalCost = service.materialCost + service.laborCost;
                    const priceDisplay = service.type === 'perUnit' ? 
                        `£${totalCost.toFixed(2)}/${currentState.unit === 'feet' ? 'sq ft' : 'sq m'}` : 
                        `£${totalCost.toFixed(2)}`;
                    
                    const optionElement = document.createElement('label');
                    optionElement.className = `additional-option ${isSelected ? 'selected' : ''}`;
                    optionElement.innerHTML = `
                        <div class="option-info">
                            <div class="option-icon">
                                <i class="${service.icon}"></i>
                            </div>
                            <div class="option-text">
                                <div class="option-name">${service.name}</div>
                                <div class="option-description">${service.description}</div>
                            </div>
                        </div>
                        <div class="option-price">
                            ${priceDisplay}
                        </div>
                        <input type="checkbox" ${isSelected ? 'checked' : ''} data-id="${service.id}">
                    `;
                    
                    additionalOptionsContainer.appendChild(optionElement);
                });
            }

            // Setup event listeners
            function setupEventListeners() {
                // Unit toggle
                unitButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const unit = this.dataset.unit;
                        switchUnit(unit);
                    });
                });

                // Room dimension inputs
                roomLengthInput.addEventListener('input', updateDimensions);
                roomWidthInput.addEventListener('input', updateDimensions);

                // Additional services checkboxes
                additionalOptionsContainer.addEventListener('change', function(e) {
                    if (e.target.type === 'checkbox') {
                        const serviceId = e.target.dataset.id;
                        const optionElement = e.target.closest('.additional-option');
                        
                        if (e.target.checked) {
                            currentState.additionalServices[serviceId] = true;
                            optionElement.classList.add('selected');
                        } else {
                            delete currentState.additionalServices[serviceId];
                            optionElement.classList.remove('selected');
                        }
                        updateQuote();
                    }
                });

                // Reset button
                resetButton.addEventListener('click', resetCalculator);

                // Request quote button
                requestButton.addEventListener('click', requestDetailedQuote);
            }

            // Switch between feet and meters
            function switchUnit(unit) {
                if (currentState.unit === unit) return;
                
                currentState.unit = unit;
                
                // Update active button
                unitButtons.forEach(button => {
                    button.classList.toggle('active', button.dataset.unit === unit);
                });
                
                // Update unit labels
                const unitLabel = unit === 'feet' ? 'ft' : 'm';
                unitLabels.forEach(label => {
                    label.textContent = unitLabel;
                });
                
                // Update area unit
                areaUnit.textContent = unit === 'feet' ? 'square feet' : 'square meters';
                
                // Convert dimensions if they exist
                if (currentState.roomLength > 0 && currentState.roomWidth > 0) {
                    if (unit === 'meters') {
                        // Convert feet to meters
                        currentState.roomLength /= 3.28084;
                        currentState.roomWidth /= 3.28084;
                    } else {
                        // Convert meters to feet
                        currentState.roomLength *= 3.28084;
                        currentState.roomWidth *= 3.28084;
                    }
                    
                    roomLengthInput.value = currentState.roomLength.toFixed(2);
                    roomWidthInput.value = currentState.roomWidth.toFixed(2);
                }
                
                // Re-render options with new prices
                renderFlooringOptions();
                renderAdditionalOptions();
                
                // Update quote
                updateQuote();
            }

            // Select flooring type
            function selectFlooring(flooringId) {
                // Update state
                currentState.selectedFlooring = flooringId;
                
                // Update visual selection
                document.querySelectorAll('.flooring-option').forEach(option => {
                    option.classList.remove('selected');
                    const badge = option.querySelector('.selected-badge');
                    if (badge) badge.remove();
                });
                
                const selectedOption = document.querySelector(`.flooring-option[data-id="${flooringId}"]`);
                selectedOption.classList.add('selected');
                selectedOption.innerHTML = `
                    <div class="selected-badge">SELECTED</div>
                    ${selectedOption.innerHTML}
                `;
                
                // Auto-open the category containing the selected flooring
                autoOpenCategory(flooringId);
                
                updateQuote();
            }

            // Update room dimensions
            function updateDimensions() {
                currentState.roomLength = parseFloat(roomLengthInput.value) || 0;
                currentState.roomWidth = parseFloat(roomWidthInput.value) || 0;
                
                // Calculate and display area
                const area = currentState.roomLength * currentState.roomWidth;
                areaValue.textContent = area.toFixed(2);
                
                updateQuote();
            }

            // Update the quote summary
            function updateQuote() {
                const area = currentState.roomLength * currentState.roomWidth;
                let totalMaterialCost = 0;
                let totalLaborCost = 0;
                let additionalMaterialCost = 0;
                let additionalLaborCost = 0;
                
                // Calculate main flooring material and labor costs
                if (currentState.selectedFlooring && area > 0) {
                    const flooring = pricingConfig.flooringTypes.find(f => f.id === currentState.selectedFlooring);
                    if (flooring) {
                        const materialCostPerUnit = currentState.unit === 'feet' ? 
                            flooring.materialCostPerUnit : 
                            flooring.materialCostPerUnit * pricingConfig.conversionFactor;
                            
                        const laborCostPerUnit = currentState.unit === 'feet' ? 
                            flooring.laborCostPerUnit : 
                            flooring.laborCostPerUnit * pricingConfig.conversionFactor;
                        
                        // Apply waste factor to material costs only
                        const adjustedArea = area * flooring.wasteFactor;
                        
                        totalMaterialCost = adjustedArea * materialCostPerUnit;
                        totalLaborCost = area * laborCostPerUnit;
                    }
                }
                
                // Calculate additional services costs
                Object.keys(currentState.additionalServices).forEach(serviceId => {
                    const service = pricingConfig.additionalServices.find(s => s.id === serviceId);
                    if (service) {
                        if (service.type === 'perUnit') {
                            // Services priced per square unit
                            const materialPrice = currentState.unit === 'feet' ? 
                                service.materialCost : 
                                service.materialCost * pricingConfig.conversionFactor;
                            const laborPrice = currentState.unit === 'feet' ? 
                                service.laborCost : 
                                service.laborCost * pricingConfig.conversionFactor;
                                
                            additionalMaterialCost += area * materialPrice;
                            additionalLaborCost += area * laborPrice;
                        } else {
                            // Fixed price services
                            additionalMaterialCost += service.materialCost;
                            additionalLaborCost += service.laborCost;
                        }
                    }
                });
                
                // Combine all costs
                const totalAdditionalCost = additionalMaterialCost + additionalLaborCost;
                const grandTotalMaterial = totalMaterialCost + additionalMaterialCost;
                const grandTotalLabor = totalLaborCost + additionalLaborCost;
                const grandTotal = grandTotalMaterial + grandTotalLabor;
                
                // Update display
                materialCostElement.textContent = `£${grandTotalMaterial.toFixed(2)}`;
                laborCostElement.textContent = `£${grandTotalLabor.toFixed(2)}`;
                additionalCostElement.textContent = `£${totalAdditionalCost.toFixed(2)}`;
                totalCostElement.textContent = `£${grandTotal.toFixed(2)}`;
                
                // Update breakdown
                document.getElementById('breakdownMaterial').textContent = `£${grandTotalMaterial.toFixed(2)}`;
                document.getElementById('breakdownLabor').textContent = `£${grandTotalLabor.toFixed(2)}`;
                document.getElementById('breakdownAdditionalValue').textContent = `£${totalAdditionalCost.toFixed(2)}`;
                
                // Show/hide additional services sections
                const additionalServicesItem = document.getElementById('additionalServicesItem');
                const breakdownAdditional = document.getElementById('breakdownAdditional');
                
                if (totalAdditionalCost > 0) {
                    additionalServicesItem.style.display = 'flex';
                    breakdownAdditional.style.display = 'flex';
                } else {
                    additionalServicesItem.style.display = 'none';
                    breakdownAdditional.style.display = 'none';
                }
            }

            // Reset the calculator
            function resetCalculator() {
                currentState = {
                    unit: 'feet',
                    selectedFlooring: null,
                    roomLength: 0,
                    roomWidth: 0,
                    additionalServices: {},
                    stairs: 0
                };
                
                // Reset inputs
                roomLengthInput.value = '';
                roomWidthInput.value = '';
                
                // Reset visual selections
                document.querySelectorAll('.flooring-option').forEach(option => {
                    option.classList.remove('selected');
                    const badge = option.querySelector('.selected-badge');
                    if (badge) badge.remove();
                });
                
                document.querySelectorAll('.additional-option').forEach(option => {
                    option.classList.remove('selected');
                    const checkbox = option.querySelector('input[type="checkbox"]');
                    if (checkbox) checkbox.checked = false;
                });
                
                // Reset unit to feet
                switchUnit('feet');
                
                // Reset categories - all closed
                document.querySelectorAll('.flooring-category').forEach(cat => {
                    cat.classList.remove('active');
                });
                
                updateQuote();
            }

            // Request detailed quote
            function requestDetailedQuote() {
                const area = currentState.roomLength * currentState.roomWidth;
                
                if (!currentState.selectedFlooring || area === 0) {
                    alert('Please select a flooring type and enter room dimensions to get a detailed quote.');
                    return;
                }
                
                // In a real application, this would submit the form to a server
                const flooring = pricingConfig.flooringTypes.find(f => f.id === currentState.selectedFlooring);
                alert(`Thank you for your ${flooring.name} quote request! Our team will contact you within 2 hours with a detailed quotation and available installation dates.`);
            }

            // Initialize the calculator when the page loads
            initCalculator();
        });
    </script>
</body>
</html>