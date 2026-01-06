# Real Estate Manager

**Real Estate Manager** is a powerful and flexible WordPress plugin designed for managing real estate listings, properties, and agents. It provides a comprehensive suite of tools to display properties with customizable status labels, calculate EMIs, and manage real estate data efficiently.

## 🚀 Features

*   **Property Management**: Easily add and manage properties with dedicated Custom Post Types (CPT).
*   **Agent Management**: Manage real estate agents and link them to properties.
*   **Advanced Taxonomies**: Organize listings by **Property Type**, **Property Status**, and **Locations** (Hierarchical: Country → State → City).
*   **Dynamic Status Labels**: Automatically display badges on property thumbnails for:
    *   For Rent / For Sale
    *   Sold
    *   ⭐ Featured
    *   New Launch (Auto-calculated based on days)
*   **Customizable Settings**:
    *   Edit label text (e.g., change "For Rent" to "On Lease").
    *   Customize label colors to match your theme.
    *   Control where labels appear (Home Page, Single Page).
*   **Interactive EMI Calculator**: built-in Loan/EMI calculator with graphical charts using Chart.js.
*   **Property Gallery**: Integrated responsive image gallery using GLightbox.
*   **Theme Integration**:
    *   Works with any theme.
    *   Option to force a default single-property layout if your theme lacks one.
    *   Theme developers can override templates by creating `single-property.php`.
*   **Internationalization Ready**: Fully translatable strings.

## 📦 Installation

1.  Download the plugin folder.
2.  Upload the `real-estate-manager` folder to your `/wp-content/plugins/` directory.
3.  Activate the plugin through the **Plugins** menu in WordPress.
4.  Navigate to **Properties > Settings** to configure your preferences.

## ⚙️ Configuration

Go to **Properties > Settings** to access the configuration panel:

*   **Rent/Sale/Sold Labels**: Customize the text shown on property cards.
*   **New Launch Days**: Define how many days a property is considered a "New Launch".
*   **Label Color**: Pick a hex color for the status badges.
*   **Default Layout**: Toggle "Yes" to use the plugin's built-in single property template if your theme doesn't support it.

## 📟 Shortcodes

### EMI Calculator
Display a fully functional EMI calculator on any page or post.

```shortcode
[emi_calculator]
```

## 🖥️ Template Overrides

The plugin supports standard WordPress template hierarchy.
To customize the single property layout, create a file named `single-property.php` in your active theme's directory. The plugin will automatically detect and use it unless "Default Layout" is forced to "Yes" in settings.

## 🤝 Contributing

Contributions are welcome! Please fork the repository and submit a pull request for any enhancements or bug fixes.

## 📝 License

This project is licensed under the GPL v2 or later.

## 👤 Author

**Hiren Gediya**
