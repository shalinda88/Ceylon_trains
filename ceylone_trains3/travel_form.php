<?php

session_start();
require_once 'db_connection.php';

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
$user_type = $is_logged_in ? $_SESSION['user_type'] : '';
?>


<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Travel Form</title>
	<link rel="stylesheet" href="assets/css/style.css">
	<link rel="stylesheet" href="assets/css/form.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav" style="height: 70px;">
                <div class="logo">
                    <img src="images/logo.jpg" alt="Ceylone Trains Logo" style="height: 150px; width: auto;">
                </div>
                <ul class="nav_links">
                    <li><a href="index.php">Home</a></li>
                    <?php if ($is_logged_in): ?>
                        <?php if ($user_type === 'admin'): ?>
                            <li><a href="admin/dashboard.php">Admin Panel</a></li>
                        <?php elseif ($user_type === 'operator'): ?>
                            <li><a href="operator/dashboard.php">Operator Panel</a></li>
                        <?php elseif ($user_type === 'passenger'): ?>
                            <li><a href="passenger/dashboard.php">My Dashboard</a></li>
                            <li><a href="search_train.php">Search traines</a></li>
                            <li><a href="send_parcel.php">Parcel</a></li>
                            <li><a href="my_bookings.php">My Bookings</a></li>
                            <li><a href="my_parcels.php">My Parcels</a></li>
                    <li ><a href="travel_form.php"> AI Traveler</a></li>

                        <?php endif; ?>
                        <li><a href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    
    <div class="travel-form-container">
        <div class="travel-form-wrapper">
            <div class="travel-form-card">
                <h2 class="travel-form-title">Plan Your Journey</h2>
                <p class="travel-form-subtitle">Let us help you create the perfect travel experience</p>
                
                <form class="travel-form" id="travelForm" method="post" action="">
                    <div class="form-row">
                        <div class="form-group-modern">
                            <label for="from" class="form-label-modern">From</label>
                            <input type="text" id="from" name="from" class="form-input-modern" value="Colombo" >
                        </div>
                        <div class="form-group-modern">
                            <label for="to" class="form-label-modern">To (Destination)</label>
                            <input type="text" id="to" name="to" class="form-input-modern" value="Anuradhapura">
                        </div>
                    </div>
                    
                    <div class="form-group-modern">
                        <label for="days" class="form-label-modern">Number of Days</label>
                        <input type="number" id="days" name="days" class="form-input-modern" min="1" max="30" value="3" required>
                    </div>
                    
                    <div class="form-group-modern full-width">
                        <label class="form-label-modern">Travel Interests <span class="optional-text">(optional)</span></label>
                        <div class="interests-grid">
                            <div class="interest-item">
                                <input type="checkbox" id="historical" name="interests[]" value="Historical" class="interest-checkbox">
                                <label for="historical" class="interest-label">
                                    <span class="interest-icon">🏛</span>
                                    <span>Historical</span>
                                </label>
                            </div>
                            <div class="interest-item">
                                <input type="checkbox" id="religious" name="interests[]" value="Religious" class="interest-checkbox">
                                <label for="religious" class="interest-label">
                                    <span class="interest-icon">🛕</span>
                                    <span>Religious</span>
                                </label>
                            </div>
                            <div class="interest-item">
                                <input type="checkbox" id="nature" name="interests[]" value="Nature" class="interest-checkbox">
                                <label for="nature" class="interest-label">
                                    <span class="interest-icon">🌳</span>
                                    <span>Nature</span>
                                </label>
                            </div>
                            <div class="interest-item">
                                <input type="checkbox" id="food" name="interests[]" value="Food" class="interest-checkbox">
                                <label for="food" class="interest-label">
                                    <span class="interest-icon">🍲</span>
                                    <span>Food</span>
                                </label>
                            </div>
                            <div class="interest-item">
                                <input type="checkbox" id="adventure" name="interests[]" value="Adventure" class="interest-checkbox">
                                <label for="adventure" class="interest-label">
                                    <span class="interest-icon">🚴‍♂️</span>
                                    <span>Adventure</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group-modern">
                            <label for="budget" class="form-label-modern">Budget Preference</label>
                            <select id="budget" name="budget" class="form-select-modern" required>
                                <option value="">Select your budget</option>
                                <option value="Low">Low Budget</option>
                                <option value="Medium">Medium Budget</option>
                                <option value="Luxury">Luxury</option>
                            </select>
                        </div>
                        <div class="form-group-modern">
                            <label for="transport" class="form-label-modern">Transport Preference</label>
                            <select id="transport" name="transport" class="form-select-modern" required>
                                <option value="">Select transport</option>
                                <option value="Public Bus">Public Bus</option>
                                <option value="Tuk-tuk">Tuk-tuk</option>
                                <option value="Rent Bicycle">Rent Bicycle</option>
                                <option value="Taxi">Taxi</option>
                                <option value="Mix">Mix of Options</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group-modern full-width text_center">
                        <button type="submit" id="submitBtn" class="submit-button-modern">Generate Travel Plan</button>
                    </div>
                </form>
                
                <!-- Loading indicator -->
                <div id="loadingIndicator" class="loading-container" style="display: none;">
                    <div class="loading-spinner"></div>
                    <p class="loading-text">Creating your personalized travel plan...</p>
                </div>
                
                <!-- Results container -->
                <div id="resultsContainer" class="results-container" style="display: none;">
                    <div class="results-content" id="resultsContent">
                        <!-- AI-generated travel plan will be displayed here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .loading-container {
            text-align: center;
            padding: 3rem;
            background: #ffffff;
            backdrop-filter: blur(20px);
            border-radius: 24px;
            margin-top: 2rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-text {
            color: #667eea;
            font-size: 1.1rem;
            font-weight: 500;
            margin: 0;
        }

        .results-container {
            margin-top: 2rem;
        }

        .results-content {
            background: #ffffff;
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .travel-plan-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .travel-plan-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .travel-plan-subtitle {
            color: #6c757d;
            font-size: 1.1rem;
        }

        .itinerary-section, .restaurants-section, .transport-section, .cost-section {
            margin-bottom: 3rem;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 3px solid #667eea;
            display: inline-block;
        }

        .day-card {
            background: #f8fafc;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            border-left: 5px solid #667eea;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .day-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .activity-item {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .activity-time {
            font-weight: 600;
            color: #667eea;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .activity-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .activity-details {
            color: #6c757d;
            margin-bottom: 0.5rem;
        }

        .restaurant-card, .transport-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .restaurant-name, .transport-type {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .cost-summary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
        }

        .total-cost {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .cost-breakdown {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .cost-item {
            background: rgba(255, 255, 255, 0.1);
            padding: 1rem;
            border-radius: 8px;
        }

        .tips-section {
            background: #f0f9ff;
            border-radius: 16px;
            padding: 2rem;
            border: 1px solid #bae6fd;
        }

        .tip-item {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            border-left: 4px solid #0ea5e9;
        }

        .error-message {
            background: #fee2e2;
            color: #dc2626;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #fecaca;
        }

        .new-plan-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 1rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            margin-top: 2rem;
            transition: all 0.3s ease;
        }

        .new-plan-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('travelForm');
            const submitBtn = document.getElementById('submitBtn');
            const loadingIndicator = document.getElementById('loadingIndicator');
            const resultsContainer = document.getElementById('resultsContainer');
            const resultsContent = document.getElementById('resultsContent');

            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                // Show loading state
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
                submitBtn.textContent = 'Generating Plan...';
                loadingIndicator.style.display = 'block';
                resultsContainer.style.display = 'none';

                // Collect form data
                const formData = {
                    from: document.getElementById('from').value,
                    to: document.getElementById('to').value,
                    days: parseInt(document.getElementById('days').value),
                    budget: document.getElementById('budget').value,
                    transport: document.getElementById('transport').value,
                    interests: []
                };

                // Collect selected interests
                const interestCheckboxes = document.querySelectorAll('input[name="interests[]"]:checked');
                interestCheckboxes.forEach(checkbox => {
                    formData.interests.push(checkbox.value);
                });

                try {
                    // Send request to backend
                    const response = await fetch('travel_form_backend.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(formData)
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const result = await response.json();
                    
                    // Hide loading state
                    loadingIndicator.style.display = 'none';
                    
                    if (result.success) {
                        displayTravelPlan(result.travel_plan, formData);
                    } else {
                        displayError(result.error || 'An error occurred while generating your travel plan.');
                    }

                } catch (error) {
                    console.error('Error:', error);
                    loadingIndicator.style.display = 'none';
                    displayError('Failed to generate travel plan. Please try again.');
                } finally {
                    // Reset button state
                    submitBtn.classList.remove('loading');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Generate Travel Plan';
                }
            });

            function displayTravelPlan(travelPlan, formData) {
                let html = '';
                
                // Header
                html += `
                    <div class="travel-plan-header">
                        <h3 class="travel-plan-title">Your ${formData.days}-Day Journey</h3>
                        <p class="travel-plan-subtitle">${formData.from} to ${formData.to} • ${formData.budget} Budget</p>
                    </div>
                `;

                // Check if we have structured data or raw response
                if (travelPlan.raw_response) {
                    html += `
                        <div class="section">
                            <h4 class="section-title">Travel Plan</h4>
                            <div class="raw-response" style="white-space: pre-wrap; background: #f8fafc; padding: 2rem; border-radius: 12px; line-height: 1.6;">
                                ${travelPlan.raw_response}
                            </div>
                        </div>
                    `;
                } else {
                    // Itinerary
                    if (travelPlan.itinerary && travelPlan.itinerary.length > 0) {
                        html += `
                            <div class="itinerary-section">
                                <h4 class="section-title">📅 Day-by-Day Itinerary</h4>
                        `;
                        
                        travelPlan.itinerary.forEach(day => {
                            html += `
                                <div class="day-card">
                                    <h5 class="day-title">Day ${day.day}: ${day.title || 'Explore & Enjoy'}</h5>
                            `;
                            
                            if (day.activities && day.activities.length > 0) {
                                day.activities.forEach(activity => {
                                    html += `
                                        <div class="activity-item">
                                            <div class="activity-time">${activity.time || 'All Day'}</div>
                                            <div class="activity-name">${activity.activity}</div>
                                            <div class="activity-details">
                                                📍 ${activity.location || ''}
                                                ${activity.duration ? `⏱️ ${activity.duration}` : ''}
                                                ${activity.cost ? `💰 ${activity.cost}` : ''}
                                            </div>
                                        </div>
                                    `;
                                });
                            }
                            
                            if (day.accommodation) {
                                html += `
                                    <div class="activity-item" style="border-left: 4px solid #f39c12;">
                                        <div class="activity-name">🏨 ${day.accommodation.name}</div>
                                        <div class="activity-details">
                                            ${day.accommodation.type} • ${day.accommodation.price_range || ''}
                                            <br>${day.accommodation.description || ''}
                                        </div>
                                    </div>
                                `;
                            }
                            
                            html += `</div>`;
                        });
                        
                        html += `</div>`;
                    }

                    // Restaurants
                    if (travelPlan.restaurants && travelPlan.restaurants.length > 0) {
                        html += `
                            <div class="restaurants-section">
                                <h4 class="section-title">🍽️ Recommended Restaurants</h4>
                        `;
                        
                        travelPlan.restaurants.forEach(restaurant => {
                            html += `
                                <div class="restaurant-card">
                                    <div class="restaurant-name">${restaurant.name}</div>
                                    <div class="activity-details">
                                        🍳 ${restaurant.cuisine || 'Local Cuisine'} • 
                                        💰 ${restaurant.budget || restaurant.price_range || 'Moderate'} • 
                                        📍 ${restaurant.location || ''}
                                    </div>
                                    ${restaurant.specialties ? `<div style="margin-top: 0.5rem;"><strong>Specialties:</strong> ${restaurant.specialties.join(', ')}</div>` : ''}
                                </div>
                            `;
                        });
                        
                        html += `</div>`;
                    }

                    // Transport Options
                    if (travelPlan.transport_options && travelPlan.transport_options.length > 0) {
                        html += `
                            <div class="transport-section">
                                <h4 class="section-title">🚗 Transport Options</h4>
                        `;
                        
                        travelPlan.transport_options.forEach(transport => {
                            html += `
                                <div class="transport-card">
                                    <div class="transport-type">${transport.type}</div>
                                    <div class="activity-details">
                                        ${transport.description}
                                        ${transport.cost ? `<br><strong>Cost:</strong> ${transport.cost}` : ''}
                                        ${transport.booking_info ? `<br><strong>Booking:</strong> ${transport.booking_info}` : ''}
                                    </div>
                                </div>
                            `;
                        });
                        
                        html += `</div>`;
                    }

                    // Cost Summary
                    if (travelPlan.total_estimated_cost) {
                        const cost = travelPlan.total_estimated_cost;
                        html += `
                            <div class="cost-section">
                                <h4 class="section-title">💰 Cost Breakdown</h4>
                                <div class="cost-summary">
                                    <div class="total-cost">${cost.total || 'Contact for pricing'}</div>
                                    <div>Total Estimated Cost</div>
                                    <div class="cost-breakdown">
                                        ${cost.accommodation ? `<div class="cost-item"><div>🏨 Accommodation</div><div>${cost.accommodation}</div></div>` : ''}
                                        ${cost.food ? `<div class="cost-item"><div>🍽️ Food</div><div>${cost.food}</div></div>` : ''}
                                        ${cost.transport ? `<div class="cost-item"><div>🚗 Transport</div><div>${cost.transport}</div></div>` : ''}
                                        ${cost.activities ? `<div class="cost-item"><div>🎯 Activities</div><div>${cost.activities}</div></div>` : ''}
                                    </div>
                                </div>
                            </div>
                        `;
                    }

                    // Tips
                    if (travelPlan.tips && travelPlan.tips.length > 0) {
                        html += `
                            <div class="tips-section">
                                <h4 class="section-title">💡 Travel Tips</h4>
                        `;
                        
                        travelPlan.tips.forEach(tip => {
                            html += `<div class="tip-item">${tip}</div>`;
                        });
                        
                        html += `</div>`;
                    }
                }

                // Add new plan button
                html += `
                    <div style="text-align: center;">
                        <button onclick="createNewPlan()" class="new-plan-btn">Create Another Plan</button>
                    </div>
                `;

                resultsContent.innerHTML = html;
                resultsContainer.style.display = 'block';
                
                // Smooth scroll to results
                resultsContainer.scrollIntoView({ behavior: 'smooth' });
            }

            function displayError(errorMessage) {
                resultsContent.innerHTML = `
                    <div class="error-message">
                        <h4>Oops! Something went wrong</h4>
                        <p>${errorMessage}</p>
                        <button onclick="createNewPlan()" class="new-plan-btn" style="margin-top: 1rem;">Try Again</button>
                    </div>
                `;
                resultsContainer.style.display = 'block';
                resultsContainer.scrollIntoView({ behavior: 'smooth' });
            }

            // Make createNewPlan function global
            window.createNewPlan = function() {
                resultsContainer.style.display = 'none';
                document.querySelector('.travel-form-card').scrollIntoView({ behavior: 'smooth' });
            };
        });
    </script>
</body>
</html>
