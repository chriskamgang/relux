import 'package:flutter/material.dart';
import 'package:relux/config/theme.dart';
import 'package:relux/models/product.dart';
import 'package:relux/screens/home/widgets/product_card.dart';

class FavoritesScreen extends StatelessWidget {
  const FavoritesScreen({super.key});

  List<Product> get _favoriteProducts => List.generate(
    6,
    (i) => Product(
      id: i,
      title: [
        'iPhone 14 Pro Max 256GB',
        'Nike Air Max 90 Taille 43',
        'Robe Wax Africaine',
        'Samsung Galaxy S24',
        'Sac a main Louis Vuitton',
        'PlayStation 5 + 2 manettes',
      ][i],
      description: 'Produit en excellent etat',
      price: [450000, 35000, 15000, 380000, 85000, 350000][i].toDouble(),
      images: ['https://picsum.photos/400/400?random=${i + 100}'],
      category: 'Electronique',
      condition: 'Tres bon etat',
      sellerId: i + 1,
      sellerName: ['Aminata', 'Moussa', 'Fatou', 'Ibrahim', 'Awa', 'Jean'][i],
      sellerCity: ['Douala', 'Dakar', 'Abidjan', 'Libreville', 'Yaounde', 'Douala'][i],
      isFavorited: true,
      favoritesCount: (i + 1) * 5,
      createdAt: DateTime.now().subtract(Duration(days: i)),
    ),
  );

  @override
  Widget build(BuildContext context) {
    final products = _favoriteProducts;

    return Scaffold(
      backgroundColor: ReluxTheme.offWhite,
      appBar: AppBar(
        title: const Text('Favoris'),
        actions: [
          TextButton(
            onPressed: () {},
            child: const Text('Tout effacer', style: TextStyle(color: ReluxTheme.grey500, fontSize: 13)),
          ),
        ],
      ),
      body: products.isEmpty
          ? _emptyState()
          : GridView.builder(
              padding: const EdgeInsets.all(12),
              gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                crossAxisCount: 2,
                mainAxisSpacing: 12,
                crossAxisSpacing: 12,
                childAspectRatio: 0.62,
              ),
              itemCount: products.length,
              itemBuilder: (context, index) {
                return ProductCard(
                  product: products[index],
                  onTap: () => Navigator.pushNamed(context, '/product', arguments: products[index]),
                  onFavorite: () {},
                );
              },
            ),
    );
  }

  Widget _emptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Container(
            width: 100,
            height: 100,
            decoration: BoxDecoration(
              color: ReluxTheme.lightGold.withValues(alpha: 0.3),
              shape: BoxShape.circle,
            ),
            child: const Icon(Icons.favorite_outline_rounded, size: 48, color: ReluxTheme.primaryGold),
          ),
          const SizedBox(height: 24),
          const Text('Pas encore de favoris', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w600)),
          const SizedBox(height: 8),
          Text(
            'Sauvegardez vos articles preferes\npour les retrouver facilement',
            textAlign: TextAlign.center,
            style: TextStyle(fontSize: 14, color: ReluxTheme.grey500, height: 1.4),
          ),
        ],
      ),
    );
  }
}
