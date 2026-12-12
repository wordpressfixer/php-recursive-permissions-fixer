# PHP Recursive File & Directory Permissions Fixer

A lightweight PHP utility to automatically fix file and directory permissions recursively. It scans the current directory and all its subdirectories, setting directories to **755** and files to **644**.

This script is useful for WordPress developers, website administrators, and hosting users who need a quick way to correct file and folder permissions.

## Features
- Recursively scans files and directories.
- Sets directory permissions to 755.
- Sets file permissions to 644.
- Processes nested folders automatically.
- No external libraries or dependencies.
- Simple and easy to use.

## How to Use
1. Download or clone this repository.
2. Upload the PHP script to your desired directory.
3. Execute it using your browser or PHP CLI.
4. The script will automatically update permissions.

## Permissions Applied

| Type | Permission |
|---|---|
| Directories | 755 |
| Files | 644 |

## Requirements
- PHP 7.0 or later.
- Server permissions allowing PHP `chmod()` execution.

## Security Notice
Run this script only in a trusted environment. It recursively modifies permissions throughout the current directory, including hidden files and subdirectories. Always take a backup before execution and remove the script after use.

---

## About the Developer

**Jekesh Kumar** is a WordPress Developer and Website Troubleshooting Specialist with experience in WordPress development, website maintenance, hosting environments, and server-side troubleshooting.

I have been working with WordPress since 2011, helping clients resolve technical website issues and maintain their online businesses.

**Website:** https://jekeshkumar.net

**Fiverr Profile:** https://www.fiverr.com/jekeshkumaroad

If you find this script useful, feel free to use it in your projects and share it with other developers.

Developed by **Jekesh Kumar**.
