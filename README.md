# Dynamic GitHub Profile Card

A custom WordPress plugin built to demonstrate API integration and secure coding practices.

## Project Description
This plugin allows users to display live GitHub profile statistics on any WordPress page using a simple shortcode. It was developed to practice building secure, scalable WordPress solutions.

## Features
- **GitHub API Integration**: Fetches real-time data including bio, repository count, and followers.
- **Performance Optimization**: Uses the WordPress Transients API to cache data, reducing external API calls.
- **Security**: Implements strict data escaping (esc_html, esc_url) to prevent vulnerabilities.
- **Clean Code**: Follows WordPress Coding Standards for better maintainability.

## Technical Stack
- **Languages**: PHP, JavaScript, HTML, CSS
- **Platform**: WordPress
- **Tools**: Git for version control

## How to Use
1. Activate the plugin in the WordPress dashboard.
2. Use the shortcode `[github_card user="your-username"]` on any page or post.