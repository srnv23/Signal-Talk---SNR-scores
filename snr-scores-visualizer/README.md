# SNR Scores Visualizer - WordPress Plugin

A beautiful visual comparison tool for displaying Signal-to-Noise Ratio (SNR) scores for different identities on your WordPress site.

## Features

- **Visual Score Comparison**: Beautiful gradient bars showing scores from 1-10
- **Flexible Display**: Support for 3-4 identities:
  - Editorial (required)
  - Experts (optional)
  - GAI-4 (LLMs average score) (required)
  - Poll Pulse (required)
- **Responsive Design**: Works perfectly on desktop, tablet, and mobile devices
- **Animated Bars**: Smooth animations when scores are displayed
- **Easy Integration**: Simple shortcode for adding scores anywhere on your site
- **Customizable**: Options to show/hide score values and customize titles

## Installation

### Method 1: Manual Installation

1. Download or clone this repository
2. Upload the `snr-scores-visualizer` folder to your WordPress `/wp-content/plugins/` directory
3. Activate the plugin through the 'Plugins' menu in WordPress

### Method 2: ZIP Upload

1. Create a ZIP file of the `snr-scores-visualizer` folder
2. In WordPress admin, go to Plugins > Add New > Upload Plugin
3. Choose the ZIP file and click 'Install Now'
4. Activate the plugin

## Usage

### Basic Usage

Use the `[snr_scores]` shortcode in any post, page, or widget:

```
[snr_scores editorial="8.5" gai4="7.2" pollpulse="9.1"]
```

### With Experts Score

Include the optional Experts score:

```
[snr_scores editorial="8.5" experts="7.8" gai4="7.2" pollpulse="9.1"]
```

### Full Example with All Options

```
[snr_scores 
    editorial="8.5" 
    experts="7.8" 
    gai4="7.2" 
    pollpulse="9.1"
    title="Signal-to-Noise Ratio Comparison"
    show_values="yes"]
```

## Shortcode Attributes

| Attribute | Required | Default | Description |
|-----------|----------|---------|-------------|
| `editorial` | Yes | 0 | Editorial score (1-10) |
| `gai4` | Yes | 0 | GAI-4 (LLMs) score (1-10) |
| `pollpulse` | Yes | 0 | Poll Pulse score (1-10) |
| `experts` | No | (empty) | Experts score (1-10) - only shown if provided |
| `title` | No | "Signal-to-Noise Ratio Scores" | Title displayed above the scores |
| `show_values` | No | "yes" | Show numeric values ("yes" or "no") |

## Score Guidelines

- **Valid Range**: 1 (least) to 10 (maximum)
- **Decimal Values**: Supported (e.g., 7.5, 8.3)
- **Out of Range**: Values below 1 or above 10 are automatically adjusted

## Visual Design

Each identity has a unique color scheme:

- **Editorial**: Purple gradient (#667eea → #764ba2)
- **Experts**: Pink gradient (#f093fb → #f5576c)
- **GAI-4**: Blue gradient (#4facfe → #00f2fe)
- **Poll Pulse**: Green gradient (#43e97b → #38f9d7)

## Examples

### Example 1: Three Scores (without Experts)

```
[snr_scores editorial="9.0" gai4="6.5" pollpulse="8.5"]
```

This displays Editorial, GAI-4, and Poll Pulse scores.

### Example 2: Four Scores (with Experts)

```
[snr_scores editorial="8.0" experts="7.5" gai4="6.0" pollpulse="8.5"]
```

This displays all four identity scores.

### Example 3: Custom Title, No Values

```
[snr_scores 
    editorial="7.5" 
    gai4="8.0" 
    pollpulse="7.0"
    title="Latest SNR Analysis"
    show_values="no"]
```

This shows only the bars without numeric values.

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Technical Details

### Files Structure

```
snr-scores-visualizer/
├── snr-scores-visualizer.php    # Main plugin file
├── assets/
│   ├── css/
│   │   └── snr-scores.css       # Stylesheet
│   └── js/
│       └── snr-scores.js        # JavaScript
└── README.md                     # This file
```

### WordPress Requirements

- WordPress 5.0 or higher
- PHP 7.0 or higher
- jQuery (included with WordPress)

## Customization

### Custom CSS

You can override the default styles by adding custom CSS to your theme:

```css
/* Change container background */
.snr-scores-container {
    background: #f5f5f5;
}

/* Modify bar height */
.snr-score-bar-container {
    height: 50px;
}

/* Custom colors for Editorial */
.snr-score-item.editorial .snr-score-bar {
    background: linear-gradient(135deg, #your-color1, #your-color2);
}
```

### Custom JavaScript

Additional functionality can be added by enqueuing your own scripts that interact with the `.snr-scores-container` elements.

## Troubleshooting

### Scores Not Displaying

- Ensure the plugin is activated
- Check that you're using the correct shortcode syntax
- Verify scores are within the 1-10 range

### Styling Issues

- Clear your site cache and browser cache
- Check for CSS conflicts with your theme
- Verify the CSS file is loading (check browser console)

### Animation Not Working

- Ensure jQuery is loading properly
- Check browser console for JavaScript errors
- Verify the JS file is loading

## Support

For issues, questions, or feature requests, please contact the Signal-Talk team or visit [https://signal-talk.com](https://signal-talk.com)

## Changelog

### Version 1.0.0
- Initial release
- Basic score visualization
- Support for 3-4 identities
- Responsive design
- Animated bars
- Shortcode implementation

## License

This plugin is licensed under GPL v2 or later.

## Credits

Developed for Signal-Talk.com (S-T)
