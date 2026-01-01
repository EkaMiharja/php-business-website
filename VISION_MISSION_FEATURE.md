# Vision & Mission Feature Implementation

## Overview

This feature adds a modern Vision & Mission management system to your PHP business website. It includes:

1. **Admin CRUD Interface** - Full Create, Read, Update, Delete functionality for managing vision and mission statements
2. **Frontend Display** - Beautiful, animated card layout on the homepage
3. **Database Integration** - MySQL table with vision/mission type differentiation
4. **Responsive Design** - Mobile-optimized styling with hover animations
5. **Dark Mode Support** - Fully compatible with dark mode theme

## Files Created/Modified

### New Files

- **`admin/vision-mission.php`** - Admin CRUD interface with modals for managing vision/mission entries
- **`vision_mission_database.sql`** - SQL file for creating the table and adding sample data

### Modified Files

- **`index.php`** - Added vision/mission section display above "Our Services"
- **`admin/includes/header.php`** - Added "Vision & Mission" menu item to admin sidebar
- **`assets/css/main.css`** - Added modern card styling with animations
- **`database.sql`** - Added vision_mission table and sample data

## Database Schema

```sql
CREATE TABLE vision_mission (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type ENUM('vision', 'mission') NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(255),
    order_by INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Fields

- **id** - Unique identifier
- **type** - Either 'vision' or 'mission'
- **title** - Short title/headline
- **description** - Detailed description (TEXT)
- **icon** - Font Awesome icon class (e.g., "fas fa-lightbulb")
- **order_by** - Display order within each type
- **created_at** - Auto timestamp when created
- **updated_at** - Auto timestamp when updated

## Features

### Admin Features (admin/vision-mission.php)

✅ **Add New Entry** - Modal form to add vision/mission
✅ **Edit Entry** - Modal form with pre-populated data
✅ **Delete Entry** - AJAX deletion with SweetAlert confirmation
✅ **Type Selection** - Dropdown to select between Vision or Mission
✅ **Icon Picker** - Text input for Font Awesome icon classes
✅ **Order Control** - Numeric field to set display order
✅ **Table Display** - Badge-styled table showing all entries

### Frontend Features (Homepage)

✅ **Vision Cards** - Displayed in 2-column grid on desktop
✅ **Mission Cards** - Displayed in 3-column grid on desktop
✅ **Hover Animations** - Smooth lift effect, scale, and shimmer
✅ **Icon Display** - Large circular icons with colors
✅ **Responsive Layout** - Mobile-optimized (1 column on mobile)
✅ **AOS Animations** - Fade-up entrance animations
✅ **Dark Mode** - Full support for dark theme

## Styling

### Colors

- **Primary Brown** - `#8B4513`
- **Secondary Brown** - `#A0522D`
- **Border** - 2px solid brown
- **Shadow** - Brown-tinted box shadows

### Animations

- **Hover Effect** - Smooth translate, scale, and shimmer
- **Entrance** - AOS fade-up with staggered delays
- **Icon Animation** - Rotate and scale on hover
- **Shimmer Effect** - Gradient overlay from left to right

## Usage

### In Admin Panel

1. Navigate to **Vision & Mission** in the admin sidebar
2. Click **"Add Vision/Mission"** to create new entry
3. Fill in:
   - **Type**: Select Vision or Mission
   - **Title**: Brief heading
   - **Icon**: Font Awesome class (e.g., `fas fa-eye`, `fas fa-bullseye`)
   - **Order**: Number for display order
   - **Description**: Detailed text
4. Click **Add** to save
5. Edit or Delete using action buttons

### On Frontend

- Vision & Mission section appears above "Our Services" on homepage
- Visions in 2-column grid
- Missions in 3-column grid
- Cards animate on page load
- Hover effects activate on mouse over

## Font Awesome Icons

Some recommended icons:

- Vision: `fas fa-eye`, `fas fa-lightbulb`, `fas fa-globe`, `fas fa-telescope`
- Mission: `fas fa-bullseye`, `fas fa-rocket`, `fas fa-handshake`, `fas fa-star`, `fas fa-compass`

## Installation

1. **Update Database**: Run the SQL to create the table:

   ```sql
   -- Option A: Import entire database.sql
   mysql -u root -p business_website < database.sql

   -- Option B: Import just vision_mission_database.sql
   mysql -u root -p business_website < vision_mission_database.sql
   ```

2. **Or use phpMyAdmin**:

   - Copy the SQL from `vision_mission_database.sql`
   - Paste into phpMyAdmin SQL tab
   - Click Execute

3. **Access Admin**:
   - Go to `http://localhost/php-business-website/admin/`
   - Login with admin credentials
   - Click "Vision & Mission" in sidebar

## Responsive Breakpoints

- **Desktop (>768px)**: 2-column grid for visions, 3-column for missions
- **Tablet (568px-768px)**: 2-column grid
- **Mobile (<568px)**: 1-column layout

## Dark Mode Support

The Vision & Mission section automatically adapts to dark mode:

- Cards maintain brown border styling
- Text colors adjust for readability
- Background uses darker shade
- All animations work smoothly

## Customization Tips

### Change Colors

Edit these in `assets/css/main.css`:

```css
.vision-mission-card {
  border: 2px solid #8b4513; /* Change this */
}

.vision-mission-icon {
  color: #8b4513; /* And this */
}
```

### Adjust Grid Layout

In `index.php`, change `col-lg-6` (for visions) or `col-lg-4` (for missions):

```php
<div class="col-lg-6 col-md-6">  <!-- Change 6 to 4 for 3-column desktop -->
```

### Modify Animations

In `assets/css/main.css`, adjust these values:

```css
.vision-mission-card:hover {
  transform: translateY(-10px) scale(1.02); /* Adjust distance and scale */
  transition: all 0.4s cubic-bezier(...); /* Change speed */
}
```

## Troubleshooting

**Icons not showing?**

- Verify Font Awesome CDN link is in `index.php`
- Check icon class name is correct (e.g., `fas fa-eye`)
- Ensure database has correct icon value

**Cards not styled properly?**

- Clear browser cache (Ctrl+F5)
- Verify `main.css` file is loaded
- Check dark mode isn't overriding styles

**Admin page not displaying?**

- Verify `check.php` includes are working
- Check user is logged in
- Verify database connection in `config.php`

**Database errors?**

- Ensure table is created before using admin
- Check MySQL user has INSERT/UPDATE/DELETE permissions
- Verify database name in `config.php` is correct
