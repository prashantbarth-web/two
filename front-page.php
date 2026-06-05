<?php
/**
 * Front Page Template for eGovtSchemes.com
 * 
 * @package Astra Child Theme
 * @subpackage eGovtSchemes
 */

get_header();
?>

<div class="egov-homepage">
	
	<!-- Hero Section -->
	<section class="hero-section">
		<div class="container">
			<div class="hero-content">
				<div class="hero-text">
					<h1 class="hero-title">Find Government Schemes You Are Eligible For</h1>
					<p class="hero-subtitle">Central and State Government Schemes, Scholarships, Subsidies, Loans, Pension Schemes and Welfare Programs Explained in Simple Language.</p>
					<div class="hero-buttons">
						<a href="#schemes-categories" class="btn btn-primary">Browse Schemes</a>
						<a href="#latest-updates" class="btn btn-secondary">Latest Updates</a>
					</div>
				</div>
				<div class="hero-illustration">
					<div class="illustration-shape shape-1"></div>
					<div class="illustration-shape shape-2"></div>
					<div class="illustration-shape shape-3"></div>
					<i class="fas fa-chart-line icon-1"></i>
					<i class="fas fa-handshake icon-2"></i>
					<i class="fas fa-certificate icon-3"></i>
				</div>
			</div>
		</div>
	</section>

	<!-- Scheme Categories Section -->
	<section id="schemes-categories" class="categories-section">
		<div class="container">
			<div class="section-header">
				<h2>Browse By Category</h2>
				<p>Explore government schemes by category to find what's right for you</p>
			</div>
			<div class="categories-grid">
				<?php
				$categories = array(
					array(
						'title' => 'Scholarships',
						'description' => 'Educational scholarships for students',
						'icon' => 'fa-book',
						'color' => 'cat-blue'
					),
					array(
						'title' => 'Farmers',
						'description' => 'Schemes for agricultural support',
						'icon' => 'fa-leaf',
						'color' => 'cat-green'
					),
					array(
						'title' => 'Women',
						'description' => 'Empowerment and welfare schemes',
						'icon' => 'fa-female',
						'color' => 'cat-pink'
					),
					array(
						'title' => 'Students',
						'description' => 'Career development programs',
						'icon' => 'fa-graduation-cap',
						'color' => 'cat-purple'
					),
					array(
						'title' => 'Senior Citizens',
						'description' => 'Pension and healthcare schemes',
						'icon' => 'fa-heart',
						'color' => 'cat-red'
					),
					array(
						'title' => 'Business Loans',
						'description' => 'Financing for entrepreneurs',
						'icon' => 'fa-briefcase',
						'color' => 'cat-orange'
					),
					array(
						'title' => 'Housing Schemes',
						'description' => 'Affordable housing programs',
						'icon' => 'fa-home',
						'color' => 'cat-teal'
					),
					array(
						'title' => 'Health Schemes',
						'description' => 'Healthcare and wellness programs',
						'icon' => 'fa-stethoscope',
						'color' => 'cat-cyan'
					),
				);

				foreach ( $categories as $category ) {
					?>
					<div class="category-card <?php echo esc_attr( $category['color'] ); ?>">
						<div class="category-icon">
							<i class="fas <?php echo esc_attr( $category['icon'] ); ?>"></i>
						</div>
						<h3><?php echo esc_html( $category['title'] ); ?></h3>
						<p><?php echo esc_html( $category['description'] ); ?></p>
						<a href="#" class="category-link">Explore <i class="fas fa-arrow-right"></i></a>
					</div>
					<?php
				}
				?>
			</div>
		</div>
	</section>

	<!-- Eligibility Finder Section -->
	<section class="eligibility-finder-section">
		<div class="container">
			<div class="eligibility-card">
				<h2>Find Your Eligible Schemes</h2>
				<p>Answer a few questions to discover schemes you qualify for</p>
				
				<form id="eligibility-form" class="eligibility-form">
					<div class="form-row">
						<div class="form-group">
							<label for="age">Your Age</label>
							<select id="age" name="age" required>
								<option value="">Select Age Range</option>
								<option value="18-25">18-25 Years</option>
								<option value="26-35">26-35 Years</option>
								<option value="36-50">36-50 Years</option>
								<option value="51-60">51-60 Years</option>
								<option value="60+">60+ Years</option>
							</select>
						</div>
						<div class="form-group">
							<label for="gender">Gender</label>
							<select id="gender" name="gender" required>
								<option value="">Select Gender</option>
								<option value="male">Male</option>
								<option value="female">Female</option>
								<option value="other">Other</option>
							</select>
						</div>
					</div>

					<div class="form-row">
						<div class="form-group">
							<label for="occupation">Occupation</label>
							<select id="occupation" name="occupation" required>
								<option value="">Select Occupation</option>
								<option value="student">Student</option>
								<option value="farmer">Farmer</option>
								<option value="businessman">Businessman</option>
								<option value="employee">Employee</option>
								<option value="unemployed">Unemployed</option>
								<option value="senior-citizen">Senior Citizen</option>
							</select>
						</div>
						<div class="form-group">
							<label for="state">State</label>
							<select id="state" name="state" required>
								<option value="">Select State</option>
								<option value="uttar-pradesh">Uttar Pradesh</option>
								<option value="bihar">Bihar</option>
								<option value="rajasthan">Rajasthan</option>
								<option value="maharashtra">Maharashtra</option>
								<option value="madhya-pradesh">Madhya Pradesh</option>
								<option value="karnataka">Karnataka</option>
								<option value="tamil-nadu">Tamil Nadu</option>
								<option value="west-bengal">West Bengal</option>
							</select>
						</div>
					</div>

					<button type="submit" class="btn btn-primary btn-large">Find Eligible Schemes</button>
				</form>
			</div>
		</div>
	</section>

	<!-- Latest Government Scheme Updates -->
	<section id="latest-updates" class="latest-updates-section">
		<div class="container">
			<div class="section-header">
				<h2>Latest Government Scheme Updates</h2>
				<p>Stay updated with recent changes and new schemes</p>
			</div>
			<div class="updates-grid">
				<?php
				$args = array(
					'posts_per_page' => 6,
					'post_type'      => 'post',
					'orderby'        => 'date',
					'order'          => 'DESC',
				);

				$query = new WP_Query( $args );

				if ( $query->have_posts() ) {
					while ( $query->have_posts() ) {
						$query->the_post();
						?>
						<article class="update-card">
							<?php
							if ( has_post_thumbnail() ) {
								?>
								<div class="card-image">
									<?php the_post_thumbnail( 'egov-medium' ); ?>
								</div>
								<?php
							}
							?>
							<div class="card-content">
								<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="card-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 15 ); ?></p>
								<a href="<?php the_permalink(); ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
							</div>
						</article>
						<?php
					}
					wp_reset_postdata();
				} else {
					?>
					<article class="update-card">
						<div class="card-content">
							<h3>No posts found</h3>
							<p>Check back soon for latest updates.</p>
						</div>
					</article>
					<?php
				}
				?>
			</div>
		</div>
	</section>

	<!-- Featured Central Government Schemes -->
	<section class="featured-schemes-section">
		<div class="container">
			<div class="section-header">
				<h2>Featured Central Government Schemes</h2>
				<p>Popular schemes helping millions of citizens</p>
			</div>
			<div class="featured-grid">
				<?php
				$featured_schemes = array(
					array(
						'title'       => 'PM Kisan',
						'description' => 'Direct income support to farmers. ₹2000 every 4 months to eligible farmers.',
						'icon'        => 'fa-leaf',
					),
					array(
						'title'       => 'PMAY',
						'description' => 'Pradhan Mantri Awas Yojana. Affordable housing for all eligible citizens.',
						'icon'        => 'fa-home',
					),
					array(
						'title'       => 'Ayushman Bharat',
						'description' => 'Free health insurance coverage. ₹5 lakh per family per year.',
						'icon'        => 'fa-heart',
					),
					array(
						'title'       => 'PM Vishwakarma',
						'description' => 'Support for traditional artisans. Training and loans up to ₹3 lakh.',
						'icon'        => 'fa-hammer',
					),
				);

				foreach ( $featured_schemes as $scheme ) {
					?>
					<div class="featured-card">
						<div class="featured-icon">
							<i class="fas <?php echo esc_attr( $scheme['icon'] ); ?>"></i>
						</div>
						<h3><?php echo esc_html( $scheme['title'] ); ?></h3>
						<p><?php echo esc_html( $scheme['description'] ); ?></p>
						<a href="#" class="btn btn-outline">Learn More</a>
					</div>
					<?php
				}
				?>
			</div>
		</div>
	</section>

	<!-- State-wise Schemes Section -->
	<section class="statewise-schemes-section">
		<div class="container">
			<div class="section-header">
				<h2>State-wise Government Schemes</h2>
				<p>Explore schemes specific to your state</p>
			</div>
			
			<div class="tabs-wrapper">
				<div class="tabs-nav">
					<button class="tab-btn active" data-tab="up">Uttar Pradesh</button>
					<button class="tab-btn" data-tab="bihar">Bihar</button>
					<button class="tab-btn" data-tab="rajasthan">Rajasthan</button>
					<button class="tab-btn" data-tab="mp">Madhya Pradesh</button>
					<button class="tab-btn" data-tab="maharashtra">Maharashtra</button>
				</div>

				<div class="tabs-content">
					<?php
					$state_schemes = array(
						'up' => array(
							'UP Scholarship Scheme',
							'UP Aawas Vikas Yojana',
							'UP Mukhyamantri Yuva Swarozgar Yojana',
						),
						'bihar' => array(
							'Bihar Student Credit Card Scheme',
							'Bihar Kushal Yuva Scheme',
							'Har Ghar Nal Se Jal Yojana',
						),
						'rajasthan' => array(
							'Rajasthan Indira Gandhi Matritva Poshan Yojana',
							'Rajasthan Nrega',
							'Rajasthan Solar Panel Scheme',
						),
						'mp' => array(
							'MP Parivarivahak Yojana',
							'MP Ladli Behna Yojana',
							'MP Mukhyamantri Medhavi Vidyarthi Yojana',
						),
						'maharashtra' => array(
							'Mahatma Jyotiba Phule Jan Aarogya Yojana',
							'Maharashtra Employment Guarantee Scheme',
							'Sukanya Samriddhi Yojana',
						),
					);

					foreach ( $state_schemes as $state => $schemes ) {
						$display = ( $state === 'up' ) ? 'display: block;' : 'display: none;';
						?>
						<div class="tab-content" id="tab-<?php echo esc_attr( $state ); ?>" style="<?php echo esc_attr( $display ); ?>">
							<div class="state-schemes-grid">
								<?php
								foreach ( $schemes as $scheme ) {
									?>
									<div class="state-scheme-card">
										<i class="fas fa-badge-check"></i>
										<h4><?php echo esc_html( $scheme ); ?></h4>
										<a href="#">View Details</a>
									</div>
									<?php
								}
								?>
							</div>
						</div>
						<?php
					}
					?>
				</div>
			</div>
		</div>
	</section>

	<!-- Government Scheme Tools -->
	<section class="tools-section">
		<div class="container">
			<div class="section-header">
				<h2>Scheme Tools & Resources</h2>
				<p>Use our tools to make informed decisions</p>
			</div>
			<div class="tools-grid">
				<?php
				$tools = array(
					array(
						'title'       => 'Eligibility Checker',
						'description' => 'Check your eligibility for various government schemes instantly',
						'icon'        => 'fa-check-circle',
					),
					array(
						'title'       => 'Scheme Calculator',
						'description' => 'Calculate benefits amount based on your income and status',
						'icon'        => 'fa-calculator',
					),
					array(
						'title'       => 'Scholarship Finder',
						'description' => 'Find scholarships matching your education level and field',
						'icon'        => 'fa-search',
					),
					array(
						'title'       => 'Pension Calculator',
						'description' => 'Calculate your expected pension amount at retirement',
						'icon'        => 'fa-piggy-bank',
					),
				);

				foreach ( $tools as $tool ) {
					?>
					<div class="tool-card">
						<div class="tool-icon">
							<i class="fas <?php echo esc_attr( $tool['icon'] ); ?>"></i>
						</div>
						<h3><?php echo esc_html( $tool['title'] ); ?></h3>
						<p><?php echo esc_html( $tool['description'] ); ?></p>
						<a href="#" class="tool-link">Use Tool <i class="fas fa-arrow-right"></i></a>
					</div>
					<?php
				}
				?>
			</div>
		</div>
	</section>

	<!-- Application Guide Timeline -->
	<section class="timeline-section">
		<div class="container">
			<div class="section-header">
				<h2>How to Apply for Government Schemes</h2>
				<p>Simple 5-step process to get your benefits</p>
			</div>
			<div class="timeline">
				<?php
				$steps = array(
					array(
						'number' => '1',
						'title'  => 'Check Eligibility',
						'desc'   => 'Verify if you meet the eligibility criteria',
					),
					array(
						'number' => '2',
						'title'  => 'Collect Documents',
						'desc'   => 'Gather required documents and proofs',
					),
					array(
						'number' => '3',
						'title'  => 'Apply Online',
						'desc'   => 'Submit your application through official portal',
					),
					array(
						'number' => '4',
						'title'  => 'Track Application',
						'desc'   => 'Monitor your application status online',
					),
					array(
						'number' => '5',
						'title'  => 'Receive Benefits',
						'desc'   => 'Get your approved benefits transferred',
					),
				);

				foreach ( $steps as $step ) {
					?>
					<div class="timeline-item">
						<div class="timeline-marker">
							<span><?php echo esc_html( $step['number'] ); ?></span>
						</div>
						<div class="timeline-content">
							<h3><?php echo esc_html( $step['title'] ); ?></h3>
							<p><?php echo esc_html( $step['desc'] ); ?></p>
						</div>
					</div>
					<?php
				}
				?>
			</div>
		</div>
	</section>

	<!-- Latest Scholarships Section -->
	<section class="scholarships-section">
		<div class="container">
			<div class="section-header">
				<h2>Latest Scholarships</h2>
				<p>Recent scholarship opportunities for students</p>
			</div>
			<div class="scholarships-grid">
				<?php
				$scholarship_args = array(
					'posts_per_page' => 6,
					'post_type'      => 'post',
					'orderby'        => 'date',
					'order'          => 'DESC',
					'tax_query'      => array(
						array(
							'taxonomy' => 'category',
							'field'    => 'slug',
							'terms'    => 'scholarship',
						),
					),
				);

				$scholarship_query = new WP_Query( $scholarship_args );

				if ( $scholarship_query->have_posts() ) {
					while ( $scholarship_query->have_posts() ) {
						$scholarship_query->the_post();
						?>
						<article class="scholarship-card">
							<?php
							if ( has_post_thumbnail() ) {
								?>
								<div class="scholarship-image">
									<?php the_post_thumbnail( 'egov-medium' ); ?>
								</div>
								<?php
							}
							?>
							<div class="scholarship-info">
								<span class="scholarship-date">
									<i class="fas fa-calendar"></i>
									<?php echo esc_html( get_the_date( 'M d, Y' ) ); ?>
								</span>
								<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<a href="<?php the_permalink(); ?>" class="btn-link">Read More <i class="fas fa-arrow-right"></i></a>
							</div>
						</article>
						<?php
					}
					wp_reset_postdata();
				} else {
					?>
					<div class="scholarship-card">
						<div class="scholarship-info">
							<h3>No scholarships found</h3>
							<p>Check back soon for scholarship opportunities.</p>
						</div>
					</div>
					<?php
				}
				?>
			</div>
		</div>
	</section>

	<!-- Schemes by Beneficiary Section -->
	<section class="beneficiary-section">
		<div class="container">
			<div class="section-header">
				<h2>Schemes by Beneficiary</h2>
				<p>Find schemes tailored for your category</p>
			</div>
			<div class="beneficiary-grid">
				<?php
				$beneficiaries = array(
					array(
						'title'   => 'Farmers',
						'gradient' => 'linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%)',
						'icon'    => 'fa-leaf',
					),
					array(
						'title'   => 'Students',
						'gradient' => 'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
						'icon'    => 'fa-graduation-cap',
					),
					array(
						'title'   => 'Women',
						'gradient' => 'linear-gradient(135deg, #30cfd0 0%, #330867 100%)',
						'icon'    => 'fa-female',
					),
					array(
						'title'   => 'Entrepreneurs',
						'gradient' => 'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)',
						'icon'    => 'fa-chart-line',
					),
					array(
						'title'   => 'Senior Citizens',
						'gradient' => 'linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%)',
						'icon'    => 'fa-heart',
					),
					array(
						'title'   => 'Job Seekers',
						'gradient' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
						'icon'    => 'fa-briefcase',
					),
				);

				foreach ( $beneficiaries as $beneficiary ) {
					?>
					<div class="beneficiary-card" style="background: <?php echo esc_attr( $beneficiary['gradient'] ); ?>;">
						<div class="beneficiary-overlay">
							<i class="fas <?php echo esc_attr( $beneficiary['icon'] ); ?>"></i>
							<h3><?php echo esc_html( $beneficiary['title'] ); ?></h3>
							<a href="#">Explore Schemes</a>
						</div>
					</div>
					<?php
				}
				?>
			</div>
		</div>
	</section>

	<!-- Trust Indicators Section -->
	<section class="trust-section">
		<div class="container">
			<div class="section-header">
				<h2>Why Choose Us?</h2>
				<p>Trusted by millions of citizens across India</p>
			</div>
			<div class="trust-grid">
				<?php
				$trust_indicators = array(
					array(
						'number'      => '5000+',
						'label'       => 'Schemes Covered',
						'icon'        => 'fa-database',
						'description' => 'Comprehensive database of all government schemes',
					),
					array(
						'number'      => 'Daily',
						'label'       => 'Updates',
						'icon'        => 'fa-sync-alt',
						'description' => 'Regular updates on scheme changes and new programs',
					),
					array(
						'number'      => '28',
						'label'       => 'State Coverage',
						'icon'        => 'fa-map',
						'description' => 'Schemes from all states and union territories',
					),
					array(
						'number'      => '100%',
						'label'       => 'Easy Guides',
						'icon'        => 'fa-book',
						'description' => 'Simple language explanations for every scheme',
					),
					array(
						'number'      => '₹0',
						'label'       => 'Free Access',
						'icon'        => 'fa-gift',
						'description' => 'Completely free, no hidden charges',
					),
				);

				foreach ( $trust_indicators as $indicator ) {
					?>
					<div class="trust-card">
						<div class="trust-icon">
							<i class="fas <?php echo esc_attr( $indicator['icon'] ); ?>"></i>
						</div>
						<h3 class="trust-number" data-count="<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $indicator['number'] ) ); ?>"><?php echo esc_html( $indicator['number'] ); ?></h3>
						<p class="trust-label"><?php echo esc_html( $indicator['label'] ); ?></p>
						<p class="trust-description"><?php echo esc_html( $indicator['description'] ); ?></p>
					</div>
					<?php
				}
				?>
			</div>
		</div>
	</section>

</div>

<?php
get_footer();
