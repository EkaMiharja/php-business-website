# Vision & Mission Feature - Quick Start Guide

## 🚀 30-Second Setup

### Step 1: Update Database

```sql
-- Copy and run this in phpMyAdmin or MySQL command line:
CREATE TABLE IF NOT EXISTS vision_mission (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type ENUM('vision', 'mission') NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(255),
    order_by INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO vision_mission (type, title, description, icon, order_by) VALUES
('vision', 'Empowering Digital Innovation', 'To be a leading platform...', 'fas fa-lightbulb', 1),
('vision', 'Global Excellence', 'To establish ourselves...', 'fas fa-globe', 2),
('mission', 'Customer Success', 'To deliver exceptional solutions...', 'fas fa-handshake', 1),
('mission', 'Quality Excellence', 'To maintain highest standards...', 'fas fa-star', 2),
('mission', 'Continuous Innovation', 'To foster culture of innovation...', 'fas fa-rocket', 3);
```

### Step 2: Verify Files Exist

Check these files are in your project:

- ✅ `/admin/vision-mission.php` - Admin CRUD interface
- ✅ `index.php` - Updated with vision/mission display
- ✅ `assets/css/main.css` - Updated with styling
- ✅ `/admin/includes/header.php` - Updated sidebar

### Step 3: Access Admin

1. Go to `http://localhost/php-business-website/admin/`
2. Login with your credentials
3. Click **"Vision & Mission"** in sidebar

### Step 4: View Frontend

1. Go to `http://localhost/php-business-website/`
2. Scroll down - you'll see **Vision & Mission** section between About and Services
3. Hover over cards to see animations

## 📋 Common Tasks

### Add a Vision Entry

1. Click "Add Vision/Mission"
2. Select **Type**: Vision
3. Enter **Title**: e.g., "Innovative Solutions"
4. Enter **Icon**: e.g., `fas fa-lightbulb` (see FONT_AWESOME_ICONS_REFERENCE.md)
5. Set **Order**: 1, 2, 3, etc.
6. Enter **Description**: Your vision statement
7. Click "Add"

### Add a Mission Entry

1. Click "Add Vision/Mission"
2. Select **Type**: Mission
3. Fill in other fields same as above
4. Click "Add"

### Edit Entry

1. Find entry in table
2. Click "Edit" button
3. Update any field
4. Click "Update"

### Delete Entry

1. Find entry in table
2. Click "Delete" button
3. Confirm in popup
4. Entry removed instantly

## 🎨 Customization Quick Tips

### Change Primary Color (Brown to Something Else)

In `assets/css/main.css`, find `.vision-mission-card` and change:

```css
border: 2px solid #8b4513; /* Change to your color */
```

And in `.vision-mission-icon`:

```css
color: #8b4513; /* Change to your color */
```

### Change Grid Layout

In `index.php`:

- For Visions, change `col-lg-6` to:
  - `col-lg-4` for 3-column
  - `col-lg-3` for 4-column
- For Missions, change `col-lg-4` to match your preference

### Remove Animation

In `assets/css/main.css`, find:

```css
.vision-mission-card:hover {
  transform: translateY(-10px) scale(1.02);
}
```

Change to:

```css
.vision-mission-card:hover {
  transform: none;
}
```

## 🐛 Troubleshooting

| Problem                         | Solution                                           |
| ------------------------------- | -------------------------------------------------- |
| Can't see Vision & Mission menu | Ensure logged into admin with proper user          |
| Icons not showing               | Check icon class format: `fas fa-name`             |
| Cards not colored               | Clear browser cache (Ctrl+Shift+Del)               |
| Database error                  | Ensure table created, run SQL from Step 1          |
| Page not loading                | Check `/admin/check.php` exists for authentication |

## 📊 Database Info

**Table**: `vision_mission`

**Fields**:

- `id` - Auto ID
- `type` - vision OR mission
- `title` - Card heading
- `icon` - Font Awesome class
- `description` - Card text
- `order_by` - Display order
- `created_at` - When created
- `updated_at` - When modified

## 🎯 What You Get

✅ Modern card design with brown theme
✅ Hover animations (lift, scale, shimmer)
✅ Separate vision and mission sections
✅ Mobile responsive layout
✅ Dark mode support
✅ Admin CRUD interface
✅ No coding required to manage content

## 📁 Files Included

1. **New Files**:

   - `/admin/vision-mission.php` - Admin interface
   - `vision_mission_database.sql` - SQL import file
   - `VISION_MISSION_FEATURE.md` - Full documentation
   - `FONT_AWESOME_ICONS_REFERENCE.md` - Icon guide
   - `IMPLEMENTATION_SUMMARY.md` - Technical details

2. **Modified Files**:
   - `index.php` - Added display section
   - `assets/css/main.css` - Added styling
   - `/admin/includes/header.php` - Added menu
   - `database.sql` - Added table

## 💡 Pro Tips

1. **Organize by Order**: Use order_by field (1, 2, 3) to control display sequence
2. **Match Icons to Content**: Choose icons that represent your vision/mission
3. **Keep Descriptions Concise**: 1-2 sentences work best on cards
4. **Test on Mobile**: Swipe/tap to see mobile responsive design
5. **Check Dark Mode**: Toggle dark mode to verify colors work well

## 🔗 Links

- Font Awesome Icons: https://fontawesome.com/icons
- Bootstrap Classes: https://getbootstrap.com/docs
- CSS Variables: See `:root` in `assets/css/main.css`

## 📞 Need Help?

Check these documentation files:

- `VISION_MISSION_FEATURE.md` - Complete feature guide
- `FONT_AWESOME_ICONS_REFERENCE.md` - Icon naming help
- `IMPLEMENTATION_SUMMARY.md` - Technical implementation details

---

**Ready to go!** Your Vision & Mission feature is now live. 🚀
