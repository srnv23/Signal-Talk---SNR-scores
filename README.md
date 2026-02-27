# Signal-Talk SNR Scores Visualizer

A beautiful WordPress plugin for displaying Signal-to-Noise Ratio (SNR) scores comparison.

## Overview

This repository contains a WordPress plugin that provides visual comparison of SNR scores for different identities:
- **Editorial** - Editorial team's assessment
- **Experts** - Expert panel's assessment (optional)
- **GAI-4 (LLMs)** - AI/LLM average score
- **Poll Pulse** - Community polling results

## Features

✨ **Beautiful Visual Design** - Gradient bars with smooth animations  
📊 **Score Comparison** - Easy-to-read comparative visualization  
📱 **Responsive** - Works on all devices  
🎨 **Customizable** - Multiple display options  
🔌 **Easy Integration** - Simple WordPress shortcode

## Quick Start

1. **Install the Plugin**
   - Copy the `snr-scores-visualizer` folder to your WordPress `/wp-content/plugins/` directory
   - Activate through WordPress admin panel

2. **Use the Shortcode**
   ```
   [snr_scores editorial="8.5" experts="7.8" gai4="7.2" pollpulse="9.1"]
   ```

3. **View the Results**
   - Beautiful gradient bars showing comparative scores
   - Scores displayed from 1 (least) to 10 (maximum)

## Demo

Open `snr-scores-visualizer/demo.html` in your browser to see the visualization in action.

## Documentation

For detailed documentation, installation instructions, and customization options, see:
- [Plugin README](snr-scores-visualizer/README.md)

## Repository Structure

```
.
├── README.md                                # This file
└── snr-scores-visualizer/                   # WordPress Plugin
    ├── snr-scores-visualizer.php           # Main plugin file
    ├── README.md                            # Detailed plugin documentation
    ├── demo.html                            # Standalone demo
    └── assets/
        ├── css/
        │   └── snr-scores.css              # Styling
        └── js/
            └── snr-scores.js               # JavaScript functionality
```

## Requirements

- WordPress 5.0 or higher
- PHP 7.0 or higher
- Modern web browser

## License

GPL v2 or later

## Credits

Developed for Signal-Talk.com
