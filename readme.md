# Cloudinary Media Manager

A PHP web application for managing photos and videos using Cloudinary cloud storage.

## Features

- ✅ Upload images and videos to Cloudinary
- ✅ View all assets, photos, or videos separately
- ✅ Delete assets from Cloudinary
- ✅ Beautiful loading skeletons
- ✅ Responsive grid layout with Tailwind CSS
- ✅ SweetAlert2 notifications

## Tech Stack

- **Backend:** PHP 7.4+
- **Frontend:** HTML, JavaScript, Tailwind CSS 4
- **Cloud Storage:** Cloudinary
- **Alerts:** SweetAlert2

## Installation

### Prerequisites

- PHP 7.4 or higher
- Composer
- Node.js & NPM
- Cloudinary account

### Setup

1. **Clone the repository**
```bash
   git clone https://github.com/your-username/cloudinary-media-manager.git
   cd cloudinary-media-manager
```

2. **Install PHP dependencies**
```bash
   composer install
```

3. **Install Node dependencies (for Tailwind CSS)**
```bash
   cd Public
   npm install
```

4. **Configure Cloudinary credentials**
   
   Copy the config example file:
```bash
   cp config.example.php config.php
```
   
   Edit `config.php` and add your Cloudinary credentials:
```php
   define('CLOUDINARY_CLOUD_NAME', 'your_cloud_name');
   define('CLOUDINARY_API_KEY', 'your_api_key');
   define('CLOUDINARY_API_SECRET', 'your_api_secret');
```

5. **Build Tailwind CSS**
```bash
   cd Public
   npm run build
   # Or for development with watch mode:
   npm run dev
```

6. **Start your server**
```bash
   # Using PHP built-in server
   php -S localhost:8000 -t Public
   
   # Or use XAMPP/WAMP and access via:
   # http://localhost/CloudinaryTest/Public/
```

7. **Access the application**
```
   http://localhost:8000
```

## Project Structure
```
CloudinaryTest/
├── Controller/
│   ├── PhotoController.php      # Fetch photos from Cloudinary
│   ├── UploadController.php     # Handle file uploads
│   └── DeleteController.php     # Handle file deletion
├── Model/
│   └── (Future database models)
├── Public/
│   ├── css/
│   │   ├── input.css           # Tailwind source
│   │   └── output.css          # Compiled CSS
│   ├── index.php               # All assets page
│   ├── photos.php              # Photos only page
│   ├── videos.php              # Videos only page
│   ├── header.php              # HTML header
│   ├── footer.php              # HTML footer
│   ├── form-upload.php         # Upload handler
│   ├── form-delete.php         # Delete handler
│   ├── fetch-photos.php        # API: Get all assets
│   ├── fetch-photos-only.php   # API: Get photos only
│   └── fetch-videos-only.php   # API: Get videos only
├── vendor/                     # PHP dependencies
├── config.php                  # Cloudinary config (git-ignored)
├── config.example.php          # Config template
├── composer.json
└── .gitignore
```

## Usage

### Upload Files
1. Click the "Upload File" button
2. Select an image or video
3. Click "Submit"

### Delete Files
1. Hover over any asset
2. Click the red delete button
3. Confirm deletion

### Filter by Type
- **All Assets:** View all photos and videos
- **Photos:** View images only
- **Videos:** View videos only

## API Endpoints

- `fetch-photos.php` - Returns all assets as JSON
- `fetch-photos-only.php` - Returns only images as JSON
- `fetch-videos-only.php` - Returns only videos as JSON

## Contributing

Pull requests are welcome! For major changes, please open an issue first.

## License

MIT

## Author

Lim Bunheng - [GitHub]([https://github.com/your-username](https://github.com/Bunheng123))
