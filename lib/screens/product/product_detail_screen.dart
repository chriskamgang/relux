import 'package:flutter/material.dart';
import 'package:cached_network_image/cached_network_image.dart';
import 'package:relux/config/theme.dart';
import 'package:relux/models/product.dart';

class ProductDetailScreen extends StatefulWidget {
  final Product product;

  const ProductDetailScreen({super.key, required this.product});

  @override
  State<ProductDetailScreen> createState() => _ProductDetailScreenState();
}

class _ProductDetailScreenState extends State<ProductDetailScreen> {
  int _currentImageIndex = 0;
  bool _isFavorited = false;

  @override
  void initState() {
    super.initState();
    _isFavorited = widget.product.isFavorited;
  }

  @override
  Widget build(BuildContext context) {
    final product = widget.product;

    return Scaffold(
      backgroundColor: ReluxTheme.white,
      body: CustomScrollView(
        slivers: [
          // Image carousel
          SliverAppBar(
            expandedHeight: MediaQuery.of(context).size.width,
            pinned: true,
            backgroundColor: ReluxTheme.white,
            leading: _circularButton(
              Icons.arrow_back_ios_new,
              () => Navigator.pop(context),
            ),
            actions: [
              _circularButton(Icons.share_outlined, () {}),
              const SizedBox(width: 8),
              _circularButton(
                _isFavorited ? Icons.favorite : Icons.favorite_border,
                () => setState(() => _isFavorited = !_isFavorited),
                color: _isFavorited ? ReluxTheme.error : null,
              ),
              const SizedBox(width: 12),
            ],
            flexibleSpace: FlexibleSpaceBar(
              background: Stack(
                children: [
                  PageView.builder(
                    itemCount: product.images.length,
                    onPageChanged: (i) => setState(() => _currentImageIndex = i),
                    itemBuilder: (context, index) {
                      return CachedNetworkImage(
                        imageUrl: product.images[index],
                        fit: BoxFit.cover,
                        placeholder: (_, _) => Container(color: ReluxTheme.grey100),
                        errorWidget: (_, _, _) => Container(
                          color: ReluxTheme.grey100,
                          child: const Icon(Icons.image, size: 64, color: ReluxTheme.grey300),
                        ),
                      );
                    },
                  ),
                  // Image counter
                  if (product.images.length > 1)
                    Positioned(
                      bottom: 16,
                      right: 16,
                      child: Container(
                        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                        decoration: BoxDecoration(
                          color: Colors.black54,
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: Text(
                          '${_currentImageIndex + 1}/${product.images.length}',
                          style: const TextStyle(color: Colors.white, fontSize: 12, fontWeight: FontWeight.w500),
                        ),
                      ),
                    ),
                ],
              ),
            ),
          ),

          // Content
          SliverToBoxAdapter(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Price + Title
                Padding(
                  padding: const EdgeInsets.fromLTRB(20, 20, 20, 0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        children: [
                          Expanded(
                            child: Text(
                              product.formattedPrice,
                              style: const TextStyle(
                                fontSize: 26,
                                fontWeight: FontWeight.w700,
                                color: ReluxTheme.primaryGold,
                              ),
                            ),
                          ),
                          if (product.isNegotiable)
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                              decoration: BoxDecoration(
                                color: ReluxTheme.accentGreen.withValues(alpha: 0.1),
                                borderRadius: BorderRadius.circular(6),
                              ),
                              child: const Text(
                                'Negociable',
                                style: TextStyle(fontSize: 12, fontWeight: FontWeight.w500, color: ReluxTheme.accentGreen),
                              ),
                            ),
                        ],
                      ),
                      const SizedBox(height: 8),
                      Text(
                        product.title,
                        style: const TextStyle(fontSize: 20, fontWeight: FontWeight.w600, color: ReluxTheme.black),
                      ),
                      const SizedBox(height: 12),
                      // Stats
                      Row(
                        children: [
                          Icon(Icons.remove_red_eye_outlined, size: 16, color: ReluxTheme.grey500),
                          const SizedBox(width: 4),
                          Text('${product.viewsCount} vues', style: TextStyle(fontSize: 13, color: ReluxTheme.grey500)),
                          const SizedBox(width: 16),
                          Icon(Icons.favorite_border, size: 16, color: ReluxTheme.grey500),
                          const SizedBox(width: 4),
                          Text('${product.favoritesCount} favoris', style: TextStyle(fontSize: 13, color: ReluxTheme.grey500)),
                          const Spacer(),
                          Text(
                            'Il y a 2h',
                            style: TextStyle(fontSize: 12, color: ReluxTheme.grey500),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),

                const SizedBox(height: 16),
                const Divider(),

                // Details
                Padding(
                  padding: const EdgeInsets.all(20),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text('Details', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w600)),
                      const SizedBox(height: 16),
                      _detailRow('Etat', product.condition),
                      _detailRow('Categorie', product.category),
                      if (product.brand != null) _detailRow('Marque', product.brand!),
                      if (product.size != null) _detailRow('Taille', product.size!),
                      if (product.color != null) _detailRow('Couleur', product.color!),
                    ],
                  ),
                ),

                const Divider(),

                // Description
                Padding(
                  padding: const EdgeInsets.all(20),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text('Description', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w600)),
                      const SizedBox(height: 12),
                      Text(
                        product.description,
                        style: TextStyle(fontSize: 15, color: ReluxTheme.grey700, height: 1.5),
                      ),
                    ],
                  ),
                ),

                const Divider(),

                // Seller info
                Padding(
                  padding: const EdgeInsets.all(20),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text('Vendeur', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w600)),
                      const SizedBox(height: 16),
                      Row(
                        children: [
                          CircleAvatar(
                            radius: 28,
                            backgroundColor: ReluxTheme.grey200,
                            child: Text(
                              product.sellerName[0],
                              style: const TextStyle(fontSize: 22, fontWeight: FontWeight.w600, color: ReluxTheme.grey700),
                            ),
                          ),
                          const SizedBox(width: 14),
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                  product.sellerName,
                                  style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w600),
                                ),
                                const SizedBox(height: 4),
                                Row(
                                  children: [
                                    Icon(Icons.location_on_outlined, size: 14, color: ReluxTheme.grey500),
                                    const SizedBox(width: 4),
                                    Text(product.sellerCity ?? '', style: TextStyle(fontSize: 13, color: ReluxTheme.grey600)),
                                    const SizedBox(width: 12),
                                    if (product.sellerRating != null) ...[
                                      const Icon(Icons.star_rounded, size: 14, color: ReluxTheme.primaryGold),
                                      const SizedBox(width: 2),
                                      Text(
                                        product.sellerRating!.toStringAsFixed(1),
                                        style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w500),
                                      ),
                                    ],
                                  ],
                                ),
                              ],
                            ),
                          ),
                          OutlinedButton(
                            onPressed: () {},
                            style: OutlinedButton.styleFrom(
                              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                              side: const BorderSide(color: ReluxTheme.grey300),
                              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                            ),
                            child: const Text('Voir profil', style: TextStyle(fontSize: 13, color: ReluxTheme.grey700)),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),

                // Delivery options
                if (product.deliveryOptions.isNotEmpty) ...[
                  const Divider(),
                  Padding(
                    padding: const EdgeInsets.all(20),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text('Livraison', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w600)),
                        const SizedBox(height: 12),
                        ...product.deliveryOptions.map((opt) => Padding(
                          padding: const EdgeInsets.only(bottom: 8),
                          child: Row(
                            children: [
                              const Icon(Icons.check_circle, size: 18, color: ReluxTheme.accentGreen),
                              const SizedBox(width: 10),
                              Text(opt, style: const TextStyle(fontSize: 14)),
                            ],
                          ),
                        )),
                      ],
                    ),
                  ),
                ],

                const SizedBox(height: 100),
              ],
            ),
          ),
        ],
      ),

      // Bottom bar
      bottomNavigationBar: Container(
        padding: EdgeInsets.fromLTRB(20, 12, 20, MediaQuery.of(context).padding.bottom + 12),
        decoration: BoxDecoration(
          color: ReluxTheme.white,
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.06),
              blurRadius: 10,
              offset: const Offset(0, -2),
            ),
          ],
        ),
        child: Row(
          children: [
            // Message button
            Expanded(
              child: SizedBox(
                height: 52,
                child: OutlinedButton.icon(
                  onPressed: () {},
                  icon: const Icon(Icons.chat_bubble_outline, size: 20),
                  label: const Text('Message'),
                  style: OutlinedButton.styleFrom(
                    foregroundColor: ReluxTheme.primaryGold,
                    side: const BorderSide(color: ReluxTheme.primaryGold, width: 1.5),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                  ),
                ),
              ),
            ),
            const SizedBox(width: 12),
            // Buy button
            Expanded(
              child: SizedBox(
                height: 52,
                child: ElevatedButton.icon(
                  onPressed: () {},
                  icon: const Icon(Icons.shopping_bag_outlined, size: 20),
                  label: const Text('Acheter'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: ReluxTheme.primaryGold,
                    foregroundColor: Colors.white,
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _circularButton(IconData icon, VoidCallback onTap, {Color? color}) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        width: 38,
        height: 38,
        margin: const EdgeInsets.only(top: 4),
        decoration: BoxDecoration(
          color: Colors.white.withValues(alpha: 0.9),
          shape: BoxShape.circle,
          boxShadow: [
            BoxShadow(color: Colors.black.withValues(alpha: 0.1), blurRadius: 4),
          ],
        ),
        child: Icon(icon, size: 20, color: color ?? ReluxTheme.grey700),
      ),
    );
  }

  Widget _detailRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: Row(
        children: [
          SizedBox(
            width: 100,
            child: Text(label, style: TextStyle(fontSize: 14, color: ReluxTheme.grey500)),
          ),
          Expanded(
            child: Text(value, style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w500)),
          ),
        ],
      ),
    );
  }
}
