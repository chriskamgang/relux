import 'package:flutter/material.dart';
import 'package:relux/config/theme.dart';
import 'package:relux/models/category.dart';
import 'package:relux/screens/home/widgets/product_card.dart';
import 'package:relux/models/product.dart';
import 'package:relux/widgets/relux_logo.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  int _selectedCategoryIndex = 0;
  final ScrollController _scrollController = ScrollController();

  // Mock data for demo
  final List<Product> _products = List.generate(
    20,
    (i) => Product(
      id: i,
      title: [
        'iPhone 14 Pro Max 256GB',
        'Nike Air Max 90 Taille 43',
        'Robe Wax Africaine',
        'Samsung Galaxy S24',
        'Sac a main Louis Vuitton',
        'PlayStation 5 + 2 manettes',
        'Montre Casio Vintage',
        'Ensemble Bazin riche',
        'MacBook Pro M2 2023',
        'Chaussures Timberland',
        'Television LG 55 pouces',
        'Parfum Dior Sauvage',
        'Velo VTT 26 pouces',
        'Canape 3 places cuir',
        'Blender Moulinex',
        'Boucles d\'oreilles or',
        'Chemise Homme slim fit',
        'Tablette iPad Air',
        'Enceinte JBL Charge 5',
        'Lunettes de soleil Ray-Ban',
      ][i],
      description: 'Produit en excellent etat, tres peu utilise.',
      price: [
        450000, 35000, 15000, 380000, 85000,
        350000, 25000, 45000, 750000, 55000,
        280000, 65000, 120000, 180000, 28000,
        42000, 12000, 320000, 48000, 35000,
      ][i].toDouble(),
      images: ['https://picsum.photos/400/400?random=$i'],
      category: ['Electronique', 'Chaussures', 'Vetements', 'Electronique', 'Accessoires',
                  'Electronique', 'Accessoires', 'Vetements', 'Electronique', 'Chaussures',
                  'Electronique', 'Beaute', 'Sports', 'Maison', 'Maison',
                  'Accessoires', 'Vetements', 'Electronique', 'Electronique', 'Accessoires'][i],
      condition: 'Tres bon etat',
      sellerId: i + 1,
      sellerName: ['Aminata D.', 'Moussa K.', 'Fatou S.', 'Ibrahim M.', 'Awa N.',
                    'Jean P.', 'Marie L.', 'Paul T.', 'Sophie R.', 'Omar B.',
                    'Aissatou D.', 'Kofi A.', 'Nadia M.', 'Eric K.', 'Celine O.',
                    'David N.', 'Grace T.', 'Samuel E.', 'Rita K.', 'Francis A.'][i],
      sellerCity: ['Douala', 'Dakar', 'Abidjan', 'Libreville', 'Yaounde',
                   'Douala', 'Abidjan', 'Dakar', 'Paris', 'Douala',
                   'Dakar', 'Accra', 'Abidjan', 'Douala', 'Yaounde',
                   'Libreville', 'Douala', 'Dakar', 'Abidjan', 'Douala'][i],
      sellerRating: 4.0 + (i % 10) / 10,
      favoritesCount: (i + 1) * 3,
      viewsCount: (i + 1) * 12,
      createdAt: DateTime.now().subtract(Duration(hours: i * 3)),
    ),
  );

  @override
  void dispose() {
    _scrollController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: ReluxTheme.offWhite,
      body: CustomScrollView(
        controller: _scrollController,
        slivers: [
          // App Bar
          SliverAppBar(
            floating: true,
            snap: true,
            automaticallyImplyLeading: false,
            backgroundColor: ReluxTheme.white,
            elevation: 0,
            toolbarHeight: 70,
            title: Row(
              children: [
                const ReluxLogoCompact(height: 36),
                const Spacer(),
                _iconButton(Icons.notifications_outlined, badge: 3),
              ],
            ),
            bottom: PreferredSize(
              preferredSize: const Size.fromHeight(60),
              child: Padding(
                padding: const EdgeInsets.fromLTRB(16, 0, 16, 12),
                child: GestureDetector(
                  onTap: () => Navigator.pushNamed(context, '/search'),
                  child: Container(
                    height: 46,
                    decoration: BoxDecoration(
                      color: ReluxTheme.grey100,
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: Row(
                      children: [
                        const SizedBox(width: 14),
                        Icon(Icons.search, color: ReluxTheme.grey500, size: 22),
                        const SizedBox(width: 10),
                        Text(
                          'Rechercher sur Relux...',
                          style: TextStyle(color: ReluxTheme.grey500, fontSize: 15),
                        ),
                      ],
                    ),
                  ),
                ),
              ),
            ),
          ),

          // Categories
          SliverToBoxAdapter(
            child: Container(
              color: ReluxTheme.white,
              padding: const EdgeInsets.only(bottom: 12),
              child: SizedBox(
                height: 90,
                child: ListView.builder(
                  scrollDirection: Axis.horizontal,
                  padding: const EdgeInsets.symmetric(horizontal: 12),
                  itemCount: Category.defaultCategories.length,
                  itemBuilder: (context, index) {
                    final cat = Category.defaultCategories[index];
                    final isSelected = index == _selectedCategoryIndex;
                    return GestureDetector(
                      onTap: () => setState(() => _selectedCategoryIndex = index),
                      child: Padding(
                        padding: const EdgeInsets.symmetric(horizontal: 6),
                        child: Column(
                          children: [
                            AnimatedContainer(
                              duration: const Duration(milliseconds: 200),
                              width: 56,
                              height: 56,
                              decoration: BoxDecoration(
                                color: isSelected ? ReluxTheme.primaryGold : cat.color,
                                borderRadius: BorderRadius.circular(16),
                                boxShadow: isSelected
                                    ? [BoxShadow(color: ReluxTheme.primaryGold.withValues(alpha: 0.3), blurRadius: 8, offset: const Offset(0, 4))]
                                    : null,
                              ),
                              child: Icon(
                                cat.icon,
                                size: 26,
                                color: isSelected ? Colors.white : ReluxTheme.grey700,
                              ),
                            ),
                            const SizedBox(height: 6),
                            Text(
                              cat.name,
                              style: TextStyle(
                                fontSize: 11,
                                fontWeight: isSelected ? FontWeight.w600 : FontWeight.w400,
                                color: isSelected ? ReluxTheme.primaryGold : ReluxTheme.grey600,
                              ),
                            ),
                          ],
                        ),
                      ),
                    );
                  },
                ),
              ),
            ),
          ),

          // Section title
          SliverToBoxAdapter(
            child: Padding(
              padding: const EdgeInsets.fromLTRB(16, 16, 16, 12),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text(
                    'Fil d\'actualite',
                    style: TextStyle(fontSize: 20, fontWeight: FontWeight.w700, color: ReluxTheme.black),
                  ),
                  Row(
                    children: [
                      _filterChip('Tout', true),
                      const SizedBox(width: 8),
                      _filterChip('Pres de moi', false),
                    ],
                  ),
                ],
              ),
            ),
          ),

          // Product Grid
          SliverPadding(
            padding: const EdgeInsets.symmetric(horizontal: 12),
            sliver: SliverGrid(
              gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                crossAxisCount: 2,
                mainAxisSpacing: 12,
                crossAxisSpacing: 12,
                childAspectRatio: 0.62,
              ),
              delegate: SliverChildBuilderDelegate(
                (context, index) {
                  return ProductCard(
                    product: _products[index],
                    onTap: () => Navigator.pushNamed(context, '/product', arguments: _products[index]),
                    onFavorite: () {},
                  );
                },
                childCount: _products.length,
              ),
            ),
          ),

          const SliverToBoxAdapter(child: SizedBox(height: 100)),
        ],
      ),
    );
  }

  Widget _iconButton(IconData icon, {int badge = 0}) {
    return Stack(
      children: [
        Container(
          width: 42,
          height: 42,
          decoration: BoxDecoration(
            color: ReluxTheme.grey100,
            borderRadius: BorderRadius.circular(12),
          ),
          child: Icon(icon, color: ReluxTheme.grey700, size: 22),
        ),
        if (badge > 0)
          Positioned(
            right: 0,
            top: 0,
            child: Container(
              padding: const EdgeInsets.all(4),
              decoration: const BoxDecoration(
                color: ReluxTheme.error,
                shape: BoxShape.circle,
              ),
              child: Text(
                '$badge',
                style: const TextStyle(color: Colors.white, fontSize: 10, fontWeight: FontWeight.w600),
              ),
            ),
          ),
      ],
    );
  }

  Widget _filterChip(String label, bool isSelected) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 6),
      decoration: BoxDecoration(
        color: isSelected ? ReluxTheme.primaryGold : ReluxTheme.grey100,
        borderRadius: BorderRadius.circular(20),
      ),
      child: Text(
        label,
        style: TextStyle(
          fontSize: 12,
          fontWeight: FontWeight.w500,
          color: isSelected ? Colors.white : ReluxTheme.grey600,
        ),
      ),
    );
  }
}
