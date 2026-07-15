<?php

/**
 * Template: Home Page Featured Section
 * Controller: FrontPage
 *
 * The template is used to display the Featured section on the home page
 *
 *
 * @var array $featured
 *
 * @author francis@cognistx.com
 */
 
?>



<div class="faq-container">
  <h2 class="faq-title">Frequently Asked Questions</h2>

  <div class="faq-item">
    <div class="faq-item-header">
      <span>What is the average timeline for home remodeling in Chicago?</span>
      <span>+</span>
    </div>
    <div class="faq-item-content">
      <p>At Airoom Architects, Builders and Remodelers, the timeline for a home remodeling in Chicago typically varies according to the project, depending on the scope. We provide detailed schedules and updates throughout every phase.</p>
    </div>
  </div>

  <div class="faq-item">
    <div class="faq-item-header">
      <span>Are you licensed and insured to remodel homes in Chicagoland?</span>
      <span>+</span>
    </div>
    <div class="faq-item-content">
      <p>Absolutely. As a fully licensed and insured home remodel company serving Chicagoland, we ensure every project meets local regulations and the highest standards of safety and craftsmanship.</p>
    </div>
  </div>

  <div class="faq-item">
    <div class="faq-item-header">
      <span>Can your home renovation service include interior and exterior work?</span>
      <span>+</span>
    </div>
    <div class="faq-item-content">
      <p>Yes, our home renovation service in Chicago covers both interior and exterior remodeling—from kitchens, baths, and basements to additions and full facade updates. We manage every element under one roof.</p>
    </div>
  </div>

  <div class="faq-item">
    <div class="faq-item-header">
      <span>Do you offer energy-efficient building options for custom homes?</span>
      <span>+</span>
    </div>
    <div class="faq-item-content">
      <p>We do. As a leading custom home builder in Chicago, we integrate energy-efficient materials and smart systems into new builds and remodels to enhance comfort, reduce costs, and support sustainability.</p>
    </div>
  </div>
</div>

<!-- Link Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300&family=Raleway:wght@400&display=swap" rel="stylesheet">

<style>
  .faq-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px;
    padding-top:50px;
  }
  .faq-title {
    text-align: center;
    font-size: 36px;
    margin-bottom: 50px;
    margin-top: 40px;
    font-family: 'EB Garamond';
    font-weight: 500;  /* Ensure weight 300 is applied */
  }
  .faq-item {
    background-color: #ffffff;
    margin: 15px 0;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    overflow: hidden;
  }
  .faq-item-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px;
    background-color: #fff;
    color: black;
    font-size: 1.2em;
    cursor: pointer;
    font-family: 'EB Garamond';
  }
  .faq-item-content {
    padding: 15px;
    display: none;
    background-color: #fff;
    font-size: 1em;
    color: #333;
    font-family: 'Raleway', sans-serif;
  }
  .faq-item.active .faq-item-content {
    display: block;
  }
  .faq-item-header:hover {
    background-color: #b02029;
    color:white;}

.faq-item.active .faq-item-header {
  background-color: #b02029;
  color: white;
}
  
  @media screen and (max-width: 768px) {
    .faq-title {
      font-size: 1.5em;
    }
    .faq-item-header {
      font-size: 1em;
    }
  }
</style>

<script>
  const faqItems = document.querySelectorAll('.faq-item-header');
  faqItems.forEach(item => {
    item.addEventListener('click', () => {
      const content = item.nextElementSibling;
      const icon = item.querySelector('span:last-child');

      item.parentElement.classList.toggle('active');

      if (item.parentElement.classList.contains('active')) {
        icon.textContent = '-';
      } else {
        icon.textContent = '+';
      }
    });
  });
</script>
<style>
  /* Basic hover effect for list items */
  #location-list li a:hover {
    color: #b02029 !important; /* Important to override inline style */
    border-left-color: #b02029 !important;
    transform: translateX(5px);
  }

  /* Hover effect for buttons */
  button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3) !important; /* Override inline shadow */
  }

  /* Base styles for the location list - for larger screens by default */
  #location-list {
    display: grid; /* Use CSS Grid for strict columns */
    grid-template-columns: repeat(4, 1fr); /* Default to 4 equal columns for PCs */
    gap: 1rem; /* Space between grid items */
    list-style: none;
    padding: 0;
    margin: 0;
    justify-content: center;
  }

  /* Responsive adjustments for columns, font size, padding, and margin */
  @media (max-width: 767px) { /* Mobile devices, usually up to 767px */
    #location-list {
      grid-template-columns: repeat(2, 1fr); /* Two columns for mobile */
      gap: 0.5rem; /* Reduced gap between grid items for mobile */
    }
    #location-list li { /* Target list items directly for padding */
      padding: 0.25rem 0.5rem !important; /* Reduced padding for list items */
    }
    #location-list li a { /* Target the links within list items for font size and left padding */
      font-size: 0.9rem !important; /* Slightly smaller text for mobile */
      padding-left: 5px !important; /* Reduced left padding for the link text */
    }
    /* Reduce padding and margin for the main container on mobile */
    .main-content-wrapper { /* Added a class for targeting this div */
        padding: 1.5rem 1rem !important; /* Reduced padding for the main container */
        margin: 20px auto !important; /* Reduced top/bottom margin for the main container */
    }
    h2 { /* Reduce margin-bottom for the heading on mobile */
        margin-bottom: 2rem !important;
        font-size: 28px !important; /* Slightly smaller font size for heading on mobile */
    }
  }

  @media (min-width: 768px) and (max-width: 991px) { /* Tablet devices, from 768px to 991px */
    #location-list {
      grid-template-columns: repeat(3, 1fr); /* Three columns for tablets */
    }
  }

  /* For PCs and larger screens, 992px and above, it will use the base 4 columns */
</style>

<div class="main-content-wrapper" style="max-width: 1200px; margin: 50px auto; padding: 3rem 2rem; background-color: #f9f9f9; border-radius: 10px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);">
  <h2 class="faq-title">Over 20,000 projects designed and built for Chicagoland homeowners
  </h2>

<div style="display: flex; justify-content: center;">
    <?php include 'search.php'; ?>
</div>

 <ul id="location-list">
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/arlington-heights-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Arlington Heights</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/aurora-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Aurora</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/barrington-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Barrington</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/barringtonhills-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Barrington Hills</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/buffalogrove-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Buffalo Grove</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Beverly</a></li>
     <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Bucktown</a></li>  
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Bronzeville</a></li>    
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/burrridge-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Burr Ridge</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/chicago-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Chicago</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/clarendonhills-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Clarendon Hills</a></li>
     <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Cathedral District</a></li>   
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/crystallake-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Crystal Lake</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/deerfield-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Deerfield</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/deerpark-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Deer Park</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/desplaines-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Des Plaines</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/downersgrove-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Downers Grove</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/elkgrovevillage-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Elk Grove Village</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/elmhurst-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Elmhurst</a></li> 
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 East Hyde PK</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/evanston-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Evanston</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Edgewater</a></li>  
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Edison Pk</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/frankfort-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Frankfort</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/glenellyn-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Glen Ellyn</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/glencoe-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Glencoe</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/glenview-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Glenview</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Gold Coast</a></li> 
     <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Golf</a></li>   
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/gurnee-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Gurnee</a></li>  
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/highland-park-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Highland Park</a></li>
      <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Hanson Pk</a></li>
          <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Hyde PK</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/hinsdale-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Hinsdale</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/hoffmanestates-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Hoffman Estates</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/inverness-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Inverness</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/itasca-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Itasca</a></li>
     <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Irving Pk</a></li>
     <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍Jefferson Pk</a></li> 
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/kenilworth-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Kenilworth</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/lagrange-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 La Grange</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍La Grange Pk</a></li> 
     <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍Lakeview</a></li>  
     <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍Loop</a></li>  
     <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍Medinah</a></li>  
      <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍Middle Edgebrook</a></li>  
      <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍Mt. Greenwood</a></li> 
      <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍Mt. Prospect</a></li>  
     <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍Lakeview Central</a></li> 
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/lakebarrington-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Lake Barrington</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/lakebluff-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Lake Bluff</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/lake-forest-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Lake Forest</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/lakezurich-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Lake Zurich</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/lemont-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Lemont</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/libertyville-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Libertyville</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/lincolnshire-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Lincolnshire</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/lincolnwood-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Lincolnwood</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/long-grove-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Long Grove</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/mortongrove-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Morton Grove</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/mundelein-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Mundelein</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/naperville-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Naperville</a></li>
    <li class="more-item" style="padding: 0.5rem 1+rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/norridge-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Norridge</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/northbarrington-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 North Barrington</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/northbrook-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Northbrook</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/northfield-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Northfield</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍Near North Side</a></li> 
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Near West Side</a></li> 
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Niles</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/oakbrook-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Oak Brook</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Old Irving Pk</a></li>  
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/oak-park-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Oak Park</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/orlandpark-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Orland Park</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/palatine-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Palatine</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Peterson Pk</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/paloshills-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Palos Hills</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/park-ridge-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Park Ridge</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/plainfield-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Plainfield</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/riverforest-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 River Forest</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Rogers Pk</a></li>  
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/riverwoods-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Riverwoods</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/saintcharles-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Saint Charles</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 South Loop</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/schaumburg-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Schaumburg</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/skokie-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Skokie</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/southbarrington-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 South Barrington</a></li>            
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Uptown</a></li> 
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/vernonhills-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Vernon Hills</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/westernsprings-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Western Springs</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 West Ridge</a></li>
    <li style="padding: 0.5rem 1rem; transition: transform 0.2s ease-in-out;"><a  style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 West Side</a></li> 
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/westmont-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Westmont</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/wheaton-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Wheaton</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/wheeling-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Wheeling</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/wilmette-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Wilmette</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/winfield-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Winfield</a></li>
    <li class="more-item" style="padding: 0.5rem 1rem; display: none; transition: transform 0.2s ease-in-out;"><a href="https://www.airoom.com/airoom-project-near-you/winnetka-home-remodeling-experts/" style="text-decoration: none; color: #555; font-size: 1.1rem; display: block; border-left: 3px solid transparent; padding-left: 10px; transition: all 0.2s ease-in-out;">📍 Winnetka</a></li>
  </ul>

  <div style="text-align: center; margin-top: 2rem;">
    <button id="show-more-btn" style="padding: 0.75rem 1.5rem; background-color: #b02029; color: white; border: none;  cursor: pointer; font-size: 1rem; font-weight: bold; transition: all 0.3s ease-in-out; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);">
      Show More Locations
    </button>
    <button id="show-less-btn" style="padding: 0.75rem 1.5rem; background-color: #b02029; color: white; border: none;  cursor: pointer; display: none; margin-left: 15px; font-size: 1rem; font-weight: bold; transition: all 0.3s ease-in-out; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);">
      Show Less Locations
    </button>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const locationList = document.getElementById('location-list');
    const showMoreBtn = document.getElementById('show-more-btn');
    const showLessBtn = document.getElementById('show-less-btn');
    const allListItems = locationList.querySelectorAll('li');
    // Set initial preview count to 20
    const initialPreviewCount = 20;

    // Function to set visibility of items, adjusted for grid layout
    function setItemVisibility(start, end, displayStyle) {
      for (let i = start; i < end; i++) {
        if (allListItems[i]) {
          // For grid items, setting display to 'block' or 'initial' (or removing 'display: none')
          // will make them visible and respect the grid layout.
          // Using 'initial' ensures it reverts to the default for a grid item.
          allListItems[i].style.display = displayStyle;
        }
      }
    }

    // Initially hide items beyond the preview count
    setItemVisibility(initialPreviewCount, allListItems.length, 'none');

    // Show More functionality
    showMoreBtn.addEventListener('click', function() {
      setItemVisibility(initialPreviewCount, allListItems.length, 'initial'); // Use 'initial' to revert to grid item display
      showMoreBtn.style.display = 'none';
      showLessBtn.style.display = 'inline-block';
    });

    // Show Less functionality
    showLessBtn.addEventListener('click', function() {
      setItemVisibility(initialPreviewCount, allListItems.length, 'none');
      showMoreBtn.style.display = 'inline-block';
      showLessBtn.style.display = 'none';
    });

    // If there are no more items than the initial preview, hide the "Show More" button
    if (allListItems.length <= initialPreviewCount) {
      showMoreBtn.style.display = 'none';
    }
  });
</script>

<div class"main-content-wrapper" style="max-width: 1200px; margin: 50px auto; padding: 3rem 2rem; background-color: #f9f9f9; border-radius: 10px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);">
      <h2 class="faq-title">What Our Clients Say About Airoom</h2>
      <script defer async src='https://cdn.trustindex.io/loader.js?c5e9f5b5265559650a86cad9e24'></script>

       <a href="https://www.airoom.com/our-reviews/">
  <div style="text-align: center;">
  <button id="show-more-btn" style="padding: 0.75rem 1.5rem; background-color: #b02029; color: white; border: none; cursor: pointer; font-size: 1rem; font-weight: bold; transition: all 0.3s ease-in-out; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);">
    Read Our Reviews
  </button>
</div>
</a>

</div>

<div class="ant-col ant-col-xs-24" style="text-align: center; padding-top: 40px; padding-bottom: 40px;">
    <h2 class="as-featured_header"><?= $featured['featured_title']; ?></h2>
    <div class="ant-row ant-row-middle featured-wrapper" style="max-width: 90%; margin: auto;">
        <div class="ant-col ant-col-xs-12 ant-col-md-4 ant-col-xl-3" style="text-align: center;">
            <div class=" gatsby-image-wrapper"
                 style="position: relative; overflow: hidden; width: 140px; height: 100px;">
                <div aria-hidden="true" style="width: 100%; padding-bottom: 56%;"></div>
                <img aria-hidden="true"
                     src="<?= wp_get_attachment_image_url($featured['featured_image_1'], 'full'); ?>"
                     alt=""
                     style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: contain; object-position: 50% 50%; opacity: 0; font-family: &quot;object-fit: contain; object-position: 50% 50%&quot;;">
                <picture>
                    <source srcset="<?= wp_get_attachment_image_url($featured['featured_image_1'], 'small'); ?> 200w"
                            sizes="(max-width: 200px) 100vw, 200px">
                    <img sizes="(max-width: 200px) 100vw, 200px"
                         srcset="<?= wp_get_attachment_image_url($featured['featured_image_1'], 'small'); ?> 200w"
                         src="<?= wp_get_attachment_image_url($featured['featured_image_1'], 'small'); ?>"
                         alt="Sheridan Road" loading="lazy"
                         style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: contain; object-position: 50% 50%; opacity: 1; transition: none 0s ease 0s; font-family: &quot;object-fit: contain; object-position: 50% 50%&quot;;">
                </picture>
                <noscript>
                    <picture>
                        <source srcset="<?= wp_get_attachment_image_url($featured['featured_image_1'], 'small'); ?> 200w"
                                sizes="(max-width: 200px) 100vw, 200px"/>
                        <img loading="lazy" sizes="(max-width: 200px) 100vw, 200px"
                             srcset="<?= wp_get_attachment_image_url($featured['featured_image_1'], 'small'); ?> 200w"
                             src="<?= wp_get_attachment_image_url($featured['featured_image_1'], 'small'); ?>"
                             alt="Sheridan Road"
                             style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                    </picture>
                </noscript>
            </div>
        </div>
        <div class="ant-col ant-col-xs-12 ant-col-md-4 ant-col-xl-3" style="text-align: center;">
            <div class=" gatsby-image-wrapper"
                 style="position: relative; overflow: hidden; width: 140px; height: 100px;">
                <div aria-hidden="true" style="width: 100%; padding-bottom: 26%;"></div>
                <img aria-hidden="true"
                     src="<?= wp_get_attachment_image_url($featured['featured_image_2'], 'full'); ?>"
                     alt=""
                     style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: contain; object-position: 50% 50%; opacity: 0; font-family: &quot;object-fit: contain; object-position: 50% 50%&quot;;">
                <picture>
                    <source srcset="<?= wp_get_attachment_image_url($featured['featured_image_2'], 'small'); ?> 200w"
                            sizes="(max-width: 200px) 100vw, 200px">
                    <img sizes="(max-width: 200px) 100vw, 200px"
                         srcset="<?= wp_get_attachment_image_url($featured['featured_image_2'], 'small'); ?> 200w"
                         src="<?= wp_get_attachment_image_url($featured['featured_image_2'], 'small'); ?>"
                         alt="Modern Luxury" loading="lazy"
                         style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: contain; object-position: 50% 50%; opacity: 1; transition: none 0s ease 0s; font-family: &quot;object-fit: contain; object-position: 50% 50%&quot;;">
                </picture>
                <noscript>
                    <picture>
                        <source srcset="<?= wp_get_attachment_image_url($featured['featured_image_2'], 'small'); ?> 200w"
                                sizes="(max-width: 200px) 100vw, 200px"/>
                        <img loading="lazy" sizes="(max-width: 200px) 100vw, 200px"
                             srcset="<?= wp_get_attachment_image_url($featured['featured_image_2'], 'small'); ?> 200w"
                             src="<?= wp_get_attachment_image_url($featured['featured_image_2'], 'small'); ?>"
                             alt="Modern Luxury"
                             style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                    </picture>
                </noscript>
            </div>
        </div>
        <div class="ant-col ant-col-xs-12 ant-col-md-4 ant-col-xl-3" style="text-align: center;">
            <div class=" gatsby-image-wrapper"
                 style="position: relative; overflow: hidden; width: 140px; height: 100px;">
                <div aria-hidden="true" style="width: 100%; padding-bottom: 55.5%;"></div>
                <img aria-hidden="true"
                     src="<?= wp_get_attachment_image_url($featured['featured_image_3'], 'full'); ?>"
                     alt=""
                     style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: contain; object-position: 50% 50%; opacity: 0; font-family: &quot;object-fit: contain; object-position: 50% 50%&quot;;">
                <picture>
                    <source srcset="<?= wp_get_attachment_image_url($featured['featured_image_3'], 'small'); ?> 200w"
                            sizes="(max-width: 200px) 100vw, 200px">
                    <img sizes="(max-width: 200px) 100vw, 200px"
                         srcset="<?= wp_get_attachment_image_url($featured['featured_image_3'], 'small'); ?> 200w"
                         src="<?= wp_get_attachment_image_url($featured['featured_image_3'], 'small'); ?>"
                         alt="Architectural Digest (AD)" loading="lazy"
                         style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: contain; object-position: 50% 50%; opacity: 1; transition: none 0s ease 0s; font-family: &quot;object-fit: contain; object-position: 50% 50%&quot;;">
                </picture>
                <noscript>
                    <picture>
                        <source srcset="<?= wp_get_attachment_image_url($featured['featured_image_3'], 'small'); ?> 200w"
                                sizes="(max-width: 200px) 100vw, 200px"/>
                        <img loading="lazy" sizes="(max-width: 200px) 100vw, 200px"
                             srcset="<?= wp_get_attachment_image_url($featured['featured_image_3'], 'small'); ?> 200w"
                             src="<?= wp_get_attachment_image_url($featured['featured_image_3'], 'small'); ?>"
                             alt="Architectural Digest (AD)"
                             style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                    </picture>
                </noscript>
            </div>
        </div>
        <div class="ant-col ant-col-xs-12 ant-col-md-4 ant-col-xl-3" style="text-align: center;">
            <div class=" gatsby-image-wrapper"
                 style="position: relative; overflow: hidden; width: 140px; height: 100px;">
                <div aria-hidden="true" style="width: 100%; padding-bottom: 33%;"></div>
                <img aria-hidden="true"
                     src="<?= wp_get_attachment_image_url($featured['featured_image_4'], 'full'); ?>"
                     alt=""
                     style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: contain; object-position: 50% 50%; opacity: 0; font-family: &quot;object-fit: contain; object-position: 50% 50%&quot;;">
                <picture>
                    <source srcset="<?= wp_get_attachment_image_url($featured['featured_image_4'], 'small'); ?> 200w"
                            sizes="(max-width: 200px) 100vw, 200px">
                    <img sizes="(max-width: 200px) 100vw, 200px"
                         srcset="<?= wp_get_attachment_image_url($featured['featured_image_4'], 'small'); ?> 200w"
                         src="<?= wp_get_attachment_image_url($featured['featured_image_4'], 'small'); ?>"
                         alt="Crain's Chicago Business" loading="lazy"
                         style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: contain; object-position: 50% 50%; opacity: 1; transition: none 0s ease 0s; font-family: &quot;object-fit: contain; object-position: 50% 50%&quot;;">
                </picture>
                <noscript>
                    <picture>
                        <source srcset="<?= wp_get_attachment_image_url($featured['featured_image_4'], 'small'); ?> 200w"
                                sizes="(max-width: 200px) 100vw, 200px"/>
                        <img loading="lazy" sizes="(max-width: 200px) 100vw, 200px"
                             srcset="<?= wp_get_attachment_image_url($featured['featured_image_4'], 'small'); ?> 200w"
                             src="<?= wp_get_attachment_image_url($featured['featured_image_4'], 'small'); ?>"
                             alt="Crain's Chicago Business "
                             style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                    </picture>
                </noscript>
            </div>
        </div>
        <div class="ant-col ant-col-xs-10 ant-col-md-4 ant-col-xl-3" style="text-align: center;">
            <div class=" gatsby-image-wrapper"
                 style="position: relative; overflow: hidden; width: 140px; height: 100px;">
                <div aria-hidden="true" style="width: 100%; padding-bottom: 18%;"></div>
                <img aria-hidden="true"
                     src="<?= wp_get_attachment_image_url($featured['featured_image_5'], 'full'); ?>"
                     alt=""
                     style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: contain; object-position: 50% 50%; opacity: 0; font-family: &quot;object-fit: contain; object-position: 50% 50%&quot;;">
                <picture>
                    <source srcset="<?= wp_get_attachment_image_url($featured['featured_image_5'], 'small'); ?> 200w"
                            sizes="(max-width: 200px) 100vw, 200px">
                    <img sizes="(max-width: 200px) 100vw, 200px"
                         srcset="<?= wp_get_attachment_image_url($featured['featured_image_5'], 'small'); ?> 200w"
                         src="<?= wp_get_attachment_image_url($featured['featured_image_5'], 'small'); ?>"
                         alt="Chicago Tribune" loading="lazy"
                         style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: contain; object-position: 50% 50%; opacity: 1; transition: none 0s ease 0s; font-family: &quot;object-fit: contain; object-position: 50% 50%&quot;;">
                </picture>
                <noscript>
                    <picture>
                        <source srcset="<?= wp_get_attachment_image_url($featured['featured_image_5'], 'small'); ?> 200w"
                                sizes="(max-width: 200px) 100vw, 200px"/>
                        <img loading="lazy" sizes="(max-width: 200px) 100vw, 200px"
                             srcset="<?= wp_get_attachment_image_url($featured['featured_image_5'], 'small'); ?> 200w"
                             src="<?= wp_get_attachment_image_url($featured['featured_image_5'], 'small'); ?>"
                             alt="Chicago Tribune"
                             style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                    </picture>
                </noscript>
            </div>
        </div>
    </div>
</div>
</script>