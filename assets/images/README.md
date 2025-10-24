# 📁 Assets Directory

## Images Folder Structure

```
images/
├── default-profile.jpg     # Default profile picture
├── default-project.jpg     # Default project thumbnail
├── profile_*.jpg           # Uploaded profile images
└── project_*.jpg           # Uploaded project images
```

## Image Upload Guidelines

### Profile Images
- **Recommended Size**: 500x500 pixels (square)
- **Format**: JPG, PNG, GIF
- **Max Size**: 2MB
- **Aspect Ratio**: 1:1 (square)

### Project Images
- **Recommended Size**: 1200x800 pixels
- **Format**: JPG, PNG, GIF
- **Max Size**: 2MB
- **Aspect Ratio**: 3:2 or 16:9

## Image Optimization Tips

1. **Compress Images**: Use tools like TinyPNG or ImageOptim
2. **Use WebP Format**: For better performance (browser support required)
3. **Lazy Loading**: Images are loaded as needed
4. **Responsive Images**: Use appropriate sizes for different devices

## Default Images

If you don't have custom images yet, the system will use default placeholders:
- `default-profile.jpg` - Generic profile avatar
- `default-project.jpg` - Generic project thumbnail

## Creating Default Images

You can create simple default images using:
- **Online Tools**: Canva, Figma, Photoshop
- **Placeholder Services**: 
  - https://placeholder.com/
  - https://picsum.photos/
  - https://via.placeholder.com/

Example URLs for testing:
- Profile: `https://via.placeholder.com/500x500/667eea/ffffff?text=Profile`
- Project: `https://via.placeholder.com/1200x800/764ba2/ffffff?text=Project`

## File Permissions

Make sure this folder has write permissions:
```bash
chmod 755 images/
```

## Security Note

- Only allow image uploads (JPG, PNG, GIF)
- Validate file types server-side
- Limit file sizes to prevent abuse
- Store in directory without script execution permissions
