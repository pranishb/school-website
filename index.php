<?php 
/**
 * Home Page
 * Main landing page displaying school information, news, events, and mission
 */

// Include header template (contains HTML opening tags and navigation menu)
include 'includes/header.php'; 
?>

<!-- MAIN CONTAINER - wraps all content with consistent styling -->
<div class="container">
    
    <!-- ABOUT US SECTION - Brief introduction to the school -->
    <section id="about-us">
        <!-- Section heading -->
        <h2>About Us</h2>
        
        <!-- School description and mission statement -->
        <p>Shree Bhanu School has been providing quality education for over 20 years. Our mission is to foster a love of learning in a safe and supportive environment.</p>
    </section>

    <!-- NEWS & EVENTS SECTION - Upcoming school events and announcements -->
    <section id="news-events">
        <!-- Section heading -->
        <h2>News & Events</h2>
        
        <!-- First event article -->
        <article>
            <!-- Event title -->
            <h3>Annual Sports Day</h3>
            <!-- Event details and date -->
            <p>Our annual sports day will be held on March 25th, 2026. All students are encouraged to participate.</p>
        </article>
        
        <!-- Second event article -->
        <article>
            <!-- Event title -->
            <h3>Science Exhibition</h3>
            <!-- Event details and date -->
            <p>The science exhibition is scheduled for April 10th, 2026. Students from classes 6 to 10 will be showcasing their projects.</p>
        </article>
    </section>

    <!-- OUR MISSION SECTION - Detailed school mission statement -->
    <section id="mission">
        <!-- Section heading -->
        <h2>Our Mission</h2>
        
        <!-- Mission description -->
        <p>To provide a stimulating learning environment with a technological orientation, which maximizes individual potential and ensures that students of all ability levels are well equipped to meet the challenges of education, work and life.</p>
    </section>
</div>

<?php 
// Include footer template (contains closing tags and links to JavaScript)
include 'includes/footer.php'; 
?>