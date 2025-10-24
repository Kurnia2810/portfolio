# 🎨 3D Models Directory

## File Structure

```
models/
└── head.glb     # Main 3D model file
```

## Supported Formats

- **GLB** (GL Transmission Format Binary) - Recommended ✅
- **GLTF** (GL Transmission Format JSON)

## Where to Get 3D Models

### Free Resources
1. **Sketchfab**: https://sketchfab.com/
   - Filter by "Downloadable" and "Free"
   - Look for CC-licensed models

2. **Poly Haven**: https://polyhaven.com/
   - High-quality, CC0 models

3. **CGTrader**: https://www.cgtrader.com/free-3d-models
   - Mix of free and paid models

4. **Free3D**: https://free3d.com/
   - Large collection of free models

### AI-Generated Models
1. **Luma AI**: https://lumalabs.ai/
   - Text/Image to 3D

2. **Meshy**: https://www.meshy.ai/
   - AI 3D model generation

3. **Rodin**: https://hyperhuman.deemos.com/rodin
   - Text to 3D diffusion

### Create Your Own
1. **Blender** (Free): https://www.blender.org/
2. **Cinema 4D** (Paid)
3. **3ds Max** (Paid)
4. **Maya** (Paid)

## Model Requirements

### Technical Specs
- **File Size**: < 10MB recommended
- **Polygons**: 50k-200k for web performance
- **Format**: GLB preferred (self-contained)
- **Textures**: Embedded in GLB or separate files
- **Animation**: Optional, supported

### Optimization Tips
1. **Reduce Polygon Count**: Use decimation/retopology
2. **Optimize Textures**: Compress to reasonable size (1K-2K)
3. **Remove Unnecessary Data**: Delete unused materials, bones
4. **Use GLB Format**: Self-contained, faster loading

## Converting Models

### Using Blender
1. Import your model (OBJ, FBX, etc.)
2. Clean up: Remove cameras, lights, unused objects
3. Export as GLB: File > Export > glTF 2.0 (.glb)
4. Export settings:
   - Format: glTF Binary (.glb)
   - Include: Selected Objects (if needed)
   - Transform: +Y Up
   - Compression: Draco (optional)

### Online Converters
1. **glTF Viewer**: https://gltf-viewer.donmccurdy.com/
2. **Blender (Web)**: https://clara.io/
3. **Model Converter**: https://products.aspose.app/3d/conversion

## Testing Your Model

### Online Viewers
1. **glTF Viewer**: https://gltf-viewer.donmccurdy.com/
2. **Three.js Editor**: https://threejs.org/editor/
3. **Model Viewer**: https://modelviewer.dev/

### Test in Your Site
1. Replace `head.glb` with your model
2. Refresh the page
3. Check browser console for errors
4. Adjust scale in code if needed

## Model Scaling

If your model appears too large or small, adjust the scale in `index.html`:

```javascript
// Find this line in the GLTFLoader callback:
model.scale.set(0.5, 0.5, 0.5);

// Increase values to make larger:
model.scale.set(1.0, 1.0, 1.0);

// Decrease values to make smaller:
model.scale.set(0.2, 0.2, 0.2);
```

## Common Issues

### Model Not Loading
- Check file path is correct: `assets/models/head.glb`
- Check file exists and is readable
- Check browser console for errors
- Verify file is valid GLB format

### Model Too Dark
- Add more lights in the scene
- Adjust material properties
- Check model has proper normals

### Model Wrong Orientation
- Rotate in Blender before export
- Or adjust rotation in code:
  ```javascript
  model.rotation.x = Math.PI / 2; // Rotate 90° on X axis
  ```

### Performance Issues
- Reduce polygon count
- Optimize textures
- Use Draco compression
- Implement LOD (Level of Detail)

## Example Models to Try

For testing, you can use these free models:

1. **Robot Head**: Perfect for tech portfolio
2. **Low Poly Character**: Good for game dev portfolio
3. **Geometric Shapes**: Abstract, modern look
4. **Product Models**: For e-commerce portfolio

## License Considerations

When using 3D models:
- ✅ Check the license (CC0, CC-BY, etc.)
- ✅ Give attribution if required
- ✅ Don't use copyrighted models without permission
- ✅ Read terms for commercial use

## File Permissions

Make sure this folder is readable:
```bash
chmod 755 models/
```

## Need Help?

If you have issues with 3D models:
1. Check browser console for errors
2. Verify file path and format
3. Test model in online viewer first
4. Consult Three.js documentation
5. Ask in Three.js community forums
