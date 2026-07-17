import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'package:relux/config/theme.dart';
import 'package:relux/config/constants.dart';
import 'dart:io';

class SellScreen extends StatefulWidget {
  const SellScreen({super.key});

  @override
  State<SellScreen> createState() => _SellScreenState();
}

class _SellScreenState extends State<SellScreen> {
  final _formKey = GlobalKey<FormState>();
  final _titleController = TextEditingController();
  final _descriptionController = TextEditingController();
  final _priceController = TextEditingController();
  final _brandController = TextEditingController();
  final List<File> _images = [];
  String? _selectedCategory;
  String? _selectedCondition;
  bool _isNegotiable = true;
  final List<String> _selectedDelivery = [];
  bool _isLoading = false;

  final ImagePicker _picker = ImagePicker();

  @override
  void dispose() {
    _titleController.dispose();
    _descriptionController.dispose();
    _priceController.dispose();
    _brandController.dispose();
    super.dispose();
  }

  Future<void> _pickImages() async {
    final result = await showModalBottomSheet<String>(
      context: context,
      backgroundColor: ReluxTheme.white,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) => Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Container(
              width: 40, height: 4,
              decoration: BoxDecoration(color: ReluxTheme.grey300, borderRadius: BorderRadius.circular(2)),
            ),
            const SizedBox(height: 24),
            ListTile(
              leading: Container(
                width: 48, height: 48,
                decoration: BoxDecoration(color: ReluxTheme.lightGold, borderRadius: BorderRadius.circular(12)),
                child: const Icon(Icons.camera_alt_rounded, color: ReluxTheme.primaryGold),
              ),
              title: const Text('Prendre une photo', style: TextStyle(fontWeight: FontWeight.w500)),
              onTap: () => Navigator.pop(context, 'camera'),
            ),
            const SizedBox(height: 8),
            ListTile(
              leading: Container(
                width: 48, height: 48,
                decoration: BoxDecoration(color: Color(0xFFD5E8D5), borderRadius: BorderRadius.circular(12)),
                child: const Icon(Icons.photo_library_rounded, color: ReluxTheme.accentGreen),
              ),
              title: const Text('Choisir dans la galerie', style: TextStyle(fontWeight: FontWeight.w500)),
              onTap: () => Navigator.pop(context, 'gallery'),
            ),
            const SizedBox(height: 16),
          ],
        ),
      ),
    );

    if (result == null) return;

    if (result == 'camera') {
      final photo = await _picker.pickImage(source: ImageSource.camera, imageQuality: 85);
      if (photo != null) setState(() => _images.add(File(photo.path)));
    } else {
      final photos = await _picker.pickMultiImage(imageQuality: 85);
      if (photos.isNotEmpty) {
        setState(() {
          for (final p in photos) {
            if (_images.length < AppConstants.maxImages) {
              _images.add(File(p.path));
            }
          }
        });
      }
    }
  }

  void _publish() {
    if (_formKey.currentState!.validate() && _images.isNotEmpty) {
      setState(() => _isLoading = true);
      Future.delayed(const Duration(seconds: 2), () {
        if (mounted) {
          setState(() => _isLoading = false);
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: const Text('Annonce publiee avec succes !'),
              backgroundColor: ReluxTheme.accentGreen,
              behavior: SnackBarBehavior.floating,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
            ),
          );
          Navigator.pop(context);
        }
      });
    } else if (_images.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: const Text('Ajoutez au moins une photo'),
          backgroundColor: ReluxTheme.error,
          behavior: SnackBarBehavior.floating,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: ReluxTheme.white,
      appBar: AppBar(
        title: const Text('Vendre un article'),
        leading: IconButton(
          icon: const Icon(Icons.close, size: 24),
          onPressed: () => Navigator.pop(context),
        ),
      ),
      body: SingleChildScrollView(
        child: Form(
          key: _formKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Images section
              Container(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        const Text('Photos', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600)),
                        const SizedBox(width: 8),
                        Text(
                          '${_images.length}/${AppConstants.maxImages}',
                          style: TextStyle(fontSize: 14, color: ReluxTheme.grey500),
                        ),
                      ],
                    ),
                    const SizedBox(height: 12),
                    SizedBox(
                      height: 110,
                      child: ListView(
                        scrollDirection: Axis.horizontal,
                        children: [
                          // Add button
                          if (_images.length < AppConstants.maxImages)
                            GestureDetector(
                              onTap: _pickImages,
                              child: Container(
                                width: 110,
                                height: 110,
                                margin: const EdgeInsets.only(right: 10),
                                decoration: BoxDecoration(
                                  color: ReluxTheme.lightGold.withValues(alpha: 0.3),
                                  borderRadius: BorderRadius.circular(14),
                                  border: Border.all(color: ReluxTheme.primaryGold.withValues(alpha: 0.3), width: 1.5, strokeAlign: BorderSide.strokeAlignInside),
                                ),
                                child: Column(
                                  mainAxisAlignment: MainAxisAlignment.center,
                                  children: [
                                    Icon(Icons.add_a_photo_rounded, size: 32, color: ReluxTheme.primaryGold),
                                    const SizedBox(height: 6),
                                    Text('Ajouter', style: TextStyle(fontSize: 12, color: ReluxTheme.primaryGold, fontWeight: FontWeight.w500)),
                                  ],
                                ),
                              ),
                            ),
                          // Image previews
                          ...List.generate(_images.length, (i) {
                            return Stack(
                              children: [
                                Container(
                                  width: 110,
                                  height: 110,
                                  margin: const EdgeInsets.only(right: 10),
                                  decoration: BoxDecoration(
                                    borderRadius: BorderRadius.circular(14),
                                    image: DecorationImage(
                                      image: FileImage(_images[i]),
                                      fit: BoxFit.cover,
                                    ),
                                  ),
                                ),
                                Positioned(
                                  top: 4,
                                  right: 14,
                                  child: GestureDetector(
                                    onTap: () => setState(() => _images.removeAt(i)),
                                    child: Container(
                                      padding: const EdgeInsets.all(4),
                                      decoration: const BoxDecoration(
                                        color: ReluxTheme.error,
                                        shape: BoxShape.circle,
                                      ),
                                      child: const Icon(Icons.close, size: 14, color: Colors.white),
                                    ),
                                  ),
                                ),
                                if (i == 0)
                                  Positioned(
                                    bottom: 4,
                                    left: 4,
                                    child: Container(
                                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                                      decoration: BoxDecoration(
                                        color: ReluxTheme.primaryGold,
                                        borderRadius: BorderRadius.circular(4),
                                      ),
                                      child: const Text('Principale', style: TextStyle(color: Colors.white, fontSize: 10, fontWeight: FontWeight.w600)),
                                    ),
                                  ),
                              ],
                            );
                          }),
                        ],
                      ),
                    ),
                  ],
                ),
              ),

              const Divider(height: 1),

              // Form fields
              Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text('Titre', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w600, color: ReluxTheme.grey700)),
                    const SizedBox(height: 8),
                    TextFormField(
                      controller: _titleController,
                      decoration: const InputDecoration(hintText: 'Ex: iPhone 14 Pro Max 256GB'),
                      validator: (v) => v == null || v.isEmpty ? 'Champ requis' : null,
                    ),
                    const SizedBox(height: 20),

                    const Text('Description', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w600, color: ReluxTheme.grey700)),
                    const SizedBox(height: 8),
                    TextFormField(
                      controller: _descriptionController,
                      maxLines: 4,
                      decoration: const InputDecoration(hintText: 'Decrivez votre article (etat, taille, defauts...)'),
                      validator: (v) => v == null || v.isEmpty ? 'Champ requis' : null,
                    ),
                    const SizedBox(height: 20),

                    const Text('Categorie', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w600, color: ReluxTheme.grey700)),
                    const SizedBox(height: 8),
                    DropdownButtonFormField<String>(
                      initialValue: _selectedCategory,
                      decoration: const InputDecoration(hintText: 'Choisir une categorie'),
                      items: AppConstants.categories.map((c) {
                        return DropdownMenuItem(value: c['name'] as String, child: Text(c['name'] as String));
                      }).toList(),
                      onChanged: (v) => setState(() => _selectedCategory = v),
                      validator: (v) => v == null ? 'Choisissez une categorie' : null,
                    ),
                    const SizedBox(height: 20),

                    const Text('Etat', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w600, color: ReluxTheme.grey700)),
                    const SizedBox(height: 8),
                    DropdownButtonFormField<String>(
                      initialValue: _selectedCondition,
                      decoration: const InputDecoration(hintText: 'Etat de l\'article'),
                      items: AppConstants.productConditions.map((c) {
                        return DropdownMenuItem(value: c, child: Text(c));
                      }).toList(),
                      onChanged: (v) => setState(() => _selectedCondition = v),
                      validator: (v) => v == null ? 'Indiquez l\'etat' : null,
                    ),
                    const SizedBox(height: 20),

                    const Text('Marque (optionnel)', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w600, color: ReluxTheme.grey700)),
                    const SizedBox(height: 8),
                    TextFormField(
                      controller: _brandController,
                      decoration: const InputDecoration(hintText: 'Ex: Nike, Samsung, Apple...'),
                    ),
                    const SizedBox(height: 20),

                    const Text('Prix', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w600, color: ReluxTheme.grey700)),
                    const SizedBox(height: 8),
                    TextFormField(
                      controller: _priceController,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(
                        hintText: '0',
                        suffixText: 'FCFA',
                        suffixStyle: TextStyle(fontWeight: FontWeight.w600, color: ReluxTheme.primaryGold),
                      ),
                      validator: (v) {
                        if (v == null || v.isEmpty) return 'Indiquez un prix';
                        if (int.tryParse(v) == null) return 'Prix invalide';
                        return null;
                      },
                    ),
                    const SizedBox(height: 12),

                    SwitchListTile(
                      contentPadding: EdgeInsets.zero,
                      title: const Text('Prix negociable', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w500)),
                      value: _isNegotiable,
                      activeTrackColor: ReluxTheme.primaryGold,
                      onChanged: (v) => setState(() => _isNegotiable = v),
                    ),
                    const SizedBox(height: 16),

                    const Text('Livraison', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w600, color: ReluxTheme.grey700)),
                    const SizedBox(height: 8),
                    ...AppConstants.deliveryOptions.map((opt) {
                      final selected = _selectedDelivery.contains(opt);
                      return CheckboxListTile(
                        contentPadding: EdgeInsets.zero,
                        title: Text(opt, style: const TextStyle(fontSize: 14)),
                        value: selected,
                        activeColor: ReluxTheme.primaryGold,
                        controlAffinity: ListTileControlAffinity.leading,
                        onChanged: (v) {
                          setState(() {
                            if (v!) {
                              _selectedDelivery.add(opt);
                            } else {
                              _selectedDelivery.remove(opt);
                            }
                          });
                        },
                      );
                    }),
                  ],
                ),
              ),

              // Publish button
              Padding(
                padding: const EdgeInsets.fromLTRB(16, 8, 16, 32),
                child: SizedBox(
                  width: double.infinity,
                  height: 56,
                  child: ElevatedButton(
                    onPressed: _isLoading ? null : _publish,
                    style: ElevatedButton.styleFrom(
                      backgroundColor: ReluxTheme.primaryGold,
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
                    ),
                    child: _isLoading
                        ? const SizedBox(width: 24, height: 24, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2.5))
                        : const Text('Publier l\'annonce', style: TextStyle(fontSize: 17, fontWeight: FontWeight.w600, color: Colors.white)),
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
