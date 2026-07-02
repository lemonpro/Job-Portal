# Job Portal WordPress Plugin

A comprehensive WordPress plugin to manage and display job postings with advanced features.

## Features

✨ **Job Management**
- Create and manage unlimited job postings
- Custom post type for jobs with standard WordPress features (title, description, featured image, excerpt)
- Clean and intuitive admin interface

🏷️ **Job Categories & Taxonomies**
- Hierarchical job categories
- Employment type taxonomy
- Easy filtering and organization

💼 **Job Details**
- Salary range (minimum and maximum)
- Job location
- Job type (Full-time, Part-time, Contract, Temporary)
- Work location type (On-site, Remote, Hybrid)
- Detailed job requirements

🔍 **Frontend Display**
- Beautiful job listing display
- Advanced filtering system
- Search functionality
- Responsive design
- Pagination support
- Single job detail page

📱 **Responsive Design**
- Mobile-friendly interface
- Adaptive layout for all devices
- Modern UI with smooth animations

📋 **Database Integration**
- All data stored in WordPress database
- Custom meta fields for job details
- Proper data sanitization and security

## Installation

### Manual Installation

1. Download or clone this repository
2. Upload the `Job-Portal` folder to `/wp-content/plugins/` directory
3. Go to WordPress Admin ��� Plugins
4. Find "Job Portal" and click "Activate"
5. Create a page and add the shortcode `[job_portal]` to display the job listing

### Via WordPress.org (when published)

1. Go to WordPress Admin → Plugins → Add New
2. Search for "Job Portal"
3. Click "Install Now" and then "Activate"

## Usage

### Adding Jobs

1. Go to **Job Portal** → **Add New Job** in WordPress admin
2. Fill in the following fields:
   - **Title**: Job title (e.g., "Senior PHP Developer")
   - **Description**: Detailed job description
   - **Job Details Meta Box**:
     - Salary Min: Minimum salary
     - Salary Max: Maximum salary
     - Job Location: Physical location of the job
     - Job Type: Full-time, Part-time, Contract, or Temporary
     - Work Location: On-site, Remote, or Hybrid
     - Job Requirements: Required qualifications and skills
   - **Categories**: Assign job category
   - **Featured Image**: Add a job cover image (optional)
   - **Excerpt**: Brief summary of the job
3. Click "Publish"

### Displaying Jobs on Frontend

#### Using Shortcode

Add the following shortcode to any page or post:

```
[job_portal]
```

This displays:
- Job search bar
- Advanced filters (location, job type, work location)
- Job listing with pagination

#### Alternative Shortcode

For just the job list without filters:

```
[job_list]
```

#### Direct URL

Visit `/jobs` to view the job archive page (requires the `job_portal` shortcode to be added to a page first).

### Admin Interface Features

**Job Listing Table** shows:
- Job title
- Location
- Salary range
- Job type
- Work location
- Publication date

Click on any job to edit details.

## File Structure

```
Job-Portal/
├── job-portal.php                 # Main plugin file
├── includes/
│   ├── class-job-portal.php       # Main plugin class
│   ├── class-job-post-type.php    # Post type registration
│   ├── class-job-taxonomy.php     # Taxonomy registration
│   ├── class-job-meta.php         # Meta box and custom fields
│   ├── class-job-admin.php        # Admin interface
│   └── class-job-frontend.php     # Frontend display
├── assets/
│   ├── css/
│   │   ├── admin.css              # Admin styles
│   │   └── frontend.css           # Frontend styles
│   └── js/
│       ├── admin.js               # Admin scripts
│       └── frontend.js            # Frontend scripts
├── templates/
│   └── single-job.php             # Single job detail template
└── README.md                       # This file
```

## Customization

### Single Job Template

To customize the single job detail page:

1. Copy `templates/single-job.php` to your theme directory as `single-job.php`
2. Edit the file to match your theme design
3. The plugin will use your theme's template

### Styling

You can override plugin styles by adding CSS to your theme's `style.css` or by creating custom CSS in your theme. The plugin uses the following CSS classes:

**Frontend Classes:**
- `.job-portal-wrapper` - Main container
- `.job-portal-filters` - Filter section
- `.job-portal-list` - Job list container
- `.job-card` - Individual job card
- `.job-single-wrapper` - Single job page

**Admin Classes:**
- `.job-meta-box` - Meta box container
- `.meta-row` - Individual meta field row

### Hooks and Filters

The plugin provides several hooks for customization:

**Actions:**
- `job_portal_initialized` - Fired when plugin is initialized
- `before_job_card` - Before each job card
- `after_job_card` - After each job card

**Filters:**
- `job_portal_query_args` - Modify job query arguments

## Database Schema

### Custom Post Type: `job`

Standard WordPress post fields plus:
- `_job_salary_min` - Minimum salary (meta)
- `_job_salary_max` - Maximum salary (meta)
- `_job_location` - Job location (meta)
- `_job_type` - Job type (meta)
- `_job_work_location` - Work location type (meta)
- `_job_requirement` - Job requirements (meta)

### Taxonomies

1. **job_category** - Hierarchical taxonomy for job categories
2. **employment_type** - Flat taxonomy for employment types

## Requirements

- WordPress 5.0 or higher
- PHP 7.2 or higher
- MySQL 5.6 or higher

## Security

The plugin implements:
- Proper data sanitization and escaping
- Nonce verification for meta box forms
- Capability checks for admin functions
- SQL injection prevention
- XSS protection

## Support

For issues, feature requests, or questions, please visit the [GitHub repository](https://github.com/lemonpro/Job-Portal).

## License

This plugin is licensed under the GPL v2 or later. See `LICENSE` file for more information.

## Changelog

### Version 1.0.0
- Initial release
- Job post type and custom fields
- Frontend job listing with filters
- Admin interface for job management
- Responsive design
- Database integration

## Credits

Developed with WordPress best practices and security standards in mind.

---

**Happy job hunting! 🎉**