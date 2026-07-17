import 'package:flutter/material.dart';
import 'package:relux/config/theme.dart';
import 'package:relux/models/category.dart';

class SearchScreen extends StatefulWidget {
  const SearchScreen({super.key});

  @override
  State<SearchScreen> createState() => _SearchScreenState();
}

class _SearchScreenState extends State<SearchScreen> {
  final _searchController = TextEditingController();
  bool _showResults = false;

  final List<String> _recentSearches = [
    'iPhone 14',
    'Nike Air Max',
    'Robe Wax',
    'PlayStation 5',
    'MacBook Pro',
  ];

  final List<String> _popularSearches = [
    'Telephone', 'Chaussures Nike', 'Vetements Wax',
    'Samsung Galaxy', 'Sac a main', 'Montre',
    'Basket', 'Ordinateur portable', 'Parfum',
  ];

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: ReluxTheme.white,
      appBar: AppBar(
        backgroundColor: ReluxTheme.white,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back_ios_new, size: 20),
          onPressed: () => Navigator.pop(context),
        ),
        title: TextField(
          controller: _searchController,
          autofocus: true,
          decoration: InputDecoration(
            hintText: 'Rechercher un produit, une marque...',
            border: InputBorder.none,
            enabledBorder: InputBorder.none,
            focusedBorder: InputBorder.none,
            fillColor: Colors.transparent,
            filled: true,
            hintStyle: TextStyle(color: ReluxTheme.grey500, fontSize: 15),
            contentPadding: EdgeInsets.zero,
          ),
          style: const TextStyle(fontSize: 15),
          onChanged: (v) => setState(() => _showResults = v.isNotEmpty),
        ),
        actions: [
          if (_searchController.text.isNotEmpty)
            IconButton(
              icon: const Icon(Icons.close, size: 20),
              onPressed: () {
                _searchController.clear();
                setState(() => _showResults = false);
              },
            ),
          IconButton(
            icon: const Icon(Icons.tune_rounded, size: 22, color: ReluxTheme.primaryGold),
            onPressed: () => _showFilters(context),
          ),
        ],
      ),
      body: _showResults ? _buildResults() : _buildSuggestions(),
    );
  }

  Widget _buildSuggestions() {
    return SingleChildScrollView(
      padding: const EdgeInsets.all(16),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Recent searches
          if (_recentSearches.isNotEmpty) ...[
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text(
                  'Recherches recentes',
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600, color: ReluxTheme.black),
                ),
                TextButton(
                  onPressed: () => setState(() => _recentSearches.clear()),
                  child: const Text('Effacer', style: TextStyle(color: ReluxTheme.grey500, fontSize: 13)),
                ),
              ],
            ),
            const SizedBox(height: 8),
            ...List.generate(_recentSearches.length, (i) {
              return ListTile(
                contentPadding: EdgeInsets.zero,
                leading: const Icon(Icons.history, color: ReluxTheme.grey500, size: 20),
                title: Text(_recentSearches[i], style: const TextStyle(fontSize: 15)),
                trailing: const Icon(Icons.north_west, color: ReluxTheme.grey400, size: 18),
                onTap: () {
                  _searchController.text = _recentSearches[i];
                  setState(() => _showResults = true);
                },
              );
            }),
            const SizedBox(height: 24),
          ],

          // Categories
          const Text(
            'Parcourir par categorie',
            style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600, color: ReluxTheme.black),
          ),
          const SizedBox(height: 16),
          GridView.builder(
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
              crossAxisCount: 4,
              mainAxisSpacing: 16,
              crossAxisSpacing: 12,
              childAspectRatio: 0.8,
            ),
            itemCount: Category.defaultCategories.length,
            itemBuilder: (context, index) {
              final cat = Category.defaultCategories[index];
              return Column(
                children: [
                  Container(
                    width: 56,
                    height: 56,
                    decoration: BoxDecoration(
                      color: cat.color,
                      borderRadius: BorderRadius.circular(16),
                    ),
                    child: Icon(cat.icon, color: ReluxTheme.grey700, size: 26),
                  ),
                  const SizedBox(height: 6),
                  Text(
                    cat.name,
                    style: const TextStyle(fontSize: 11, color: ReluxTheme.grey700),
                    textAlign: TextAlign.center,
                  ),
                ],
              );
            },
          ),

          const SizedBox(height: 24),
          // Popular searches
          const Text(
            'Recherches populaires',
            style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600, color: ReluxTheme.black),
          ),
          const SizedBox(height: 12),
          Wrap(
            spacing: 8,
            runSpacing: 8,
            children: _popularSearches.map((s) {
              return GestureDetector(
                onTap: () {
                  _searchController.text = s;
                  setState(() => _showResults = true);
                },
                child: Container(
                  padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
                  decoration: BoxDecoration(
                    color: ReluxTheme.grey100,
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: Text(s, style: const TextStyle(fontSize: 13, color: ReluxTheme.grey700)),
                ),
              );
            }).toList(),
          ),
        ],
      ),
    );
  }

  Widget _buildResults() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(Icons.search, size: 64, color: ReluxTheme.grey300),
          const SizedBox(height: 16),
          Text(
            'Recherche en cours...',
            style: TextStyle(fontSize: 16, color: ReluxTheme.grey500),
          ),
        ],
      ),
    );
  }

  void _showFilters(BuildContext context) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: ReluxTheme.white,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) {
        return DraggableScrollableSheet(
          initialChildSize: 0.7,
          minChildSize: 0.5,
          maxChildSize: 0.9,
          expand: false,
          builder: (context, scrollController) {
            return SingleChildScrollView(
              controller: scrollController,
              padding: const EdgeInsets.all(24),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Center(
                    child: Container(
                      width: 40,
                      height: 4,
                      decoration: BoxDecoration(
                        color: ReluxTheme.grey300,
                        borderRadius: BorderRadius.circular(2),
                      ),
                    ),
                  ),
                  const SizedBox(height: 20),
                  const Text('Filtres', style: TextStyle(fontSize: 22, fontWeight: FontWeight.w700)),
                  const SizedBox(height: 24),

                  const Text('Trier par', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600)),
                  const SizedBox(height: 12),
                  Wrap(
                    spacing: 8,
                    runSpacing: 8,
                    children: ['Pertinence', 'Plus recent', 'Prix croissant', 'Prix decroissant'].map((s) {
                      return ChoiceChip(label: Text(s), selected: s == 'Pertinence', onSelected: (_) {});
                    }).toList(),
                  ),
                  const SizedBox(height: 24),

                  const Text('Etat', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600)),
                  const SizedBox(height: 12),
                  Wrap(
                    spacing: 8,
                    runSpacing: 8,
                    children: ['Neuf', 'Tres bon etat', 'Bon etat', 'Satisfaisant'].map((s) {
                      return FilterChip(label: Text(s), selected: false, onSelected: (_) {});
                    }).toList(),
                  ),
                  const SizedBox(height: 24),

                  const Text('Prix', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600)),
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      Expanded(
                        child: TextField(
                          keyboardType: TextInputType.number,
                          decoration: const InputDecoration(hintText: 'Min (FCFA)'),
                        ),
                      ),
                      const Padding(
                        padding: EdgeInsets.symmetric(horizontal: 12),
                        child: Text('-', style: TextStyle(fontSize: 20)),
                      ),
                      Expanded(
                        child: TextField(
                          keyboardType: TextInputType.number,
                          decoration: const InputDecoration(hintText: 'Max (FCFA)'),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 32),

                  SizedBox(
                    width: double.infinity,
                    height: 56,
                    child: ElevatedButton(
                      onPressed: () => Navigator.pop(context),
                      child: const Text('Appliquer les filtres'),
                    ),
                  ),
                  const SizedBox(height: 16),
                ],
              ),
            );
          },
        );
      },
    );
  }
}
