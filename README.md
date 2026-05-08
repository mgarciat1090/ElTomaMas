# El Toma Más - WordPress Theme

A clean, modern WordPress theme built with Bootstrap 5.

## Features

- ✅ Bootstrap 5.3.2 integration
- ✅ Responsive design
- ✅ Custom navigation walker for Bootstrap dropdowns
- ✅ Widget-ready sidebar
- ✅ Multiple template files (front-page, single, page, archive, search, 404)
- ✅ Custom logo support
- ✅ Featured image support
- ✅ Translation ready
- ✅ SEO-friendly markup
- ✅ Custom menu locations (primary & footer)

## Installation

1. Download or clone this theme
2. Upload the `wordpress-theme` folder to `/wp-content/themes/` on your WordPress installation
3. Rename the folder to `eltomamas` (or your preferred name)
4. Go to **Appearance > Themes** in your WordPress admin
5. Activate the **El Toma Más** theme

## Setup

### Menus
1. Go to **Appearance > Menus**
2. Create a new menu
3. Assign it to "Primary Menu" location for the main navigation
4. Optionally create a footer menu

### Widgets
1. Go to **Appearance > Widgets**
2. Add widgets to the "Sidebar" area

### Homepage
1. Create a new page (e.g., "Home")
2. Go to **Settings > Reading**
3. Select "A static page" and choose your page
4. The theme will use `front-page.php` template

### Logo
1. Go to **Appearance > Customize**
2. Navigate to **Site Identity**
3. Upload your logo

## File Structure

```
wordpress-theme/
├── style.css           # Main stylesheet with theme headers
├── functions.php       # Theme functions and setup
├── header.php          # Header template
├── footer.php          # Footer template
├── index.php           # Main template (blog page)
├── front-page.php      # Homepage template
├── single.php          # Single post template
├── page.php            # Page template
├── archive.php         # Archive template (categories, tags)
├── search.php          # Search results template
├── 404.php             # 404 error page
├── sidebar.php         # Sidebar template
├── searchform.php      # Custom search form
├── js/
│   └── main.js         # Custom JavaScript
└── README.md           # This file
```

## Customization

### Colors
Edit the color variables in `style.css` or add custom CSS via **Appearance > Customize > Additional CSS**

### JavaScript
Add your custom JavaScript to `js/main.js` - it's already wrapped in a jQuery function

### Bootstrap Components
The theme includes Bootstrap 5.3.2 via CDN. You can use any Bootstrap components in your content or templates.

### Adding RevSlider or Other Plugins
The theme is compatible with popular plugins. Simply install and configure them as needed.

If you're using Revolution Slider:
1. Install the plugin
2. The theme will automatically load jQuery properly
3. No additional configuration needed

## Support

For issues or questions, please contact the theme developer.

## License

This theme is licensed under the GNU General Public License v2 or later.

## Credits

- Built with [Bootstrap 5](https://getbootstrap.com/)
- Developed for El Toma Más
