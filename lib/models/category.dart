import 'package:flutter/material.dart';

class Category {
  final int id;
  final String name;
  final IconData icon;
  final Color color;
  final int productCount;

  const Category({
    required this.id,
    required this.name,
    required this.icon,
    required this.color,
    this.productCount = 0,
  });

  static List<Category> defaultCategories = [
    const Category(id: 1, name: 'Vetements', icon: Icons.checkroom, color: Color(0xFFE8D5B7)),
    const Category(id: 2, name: 'Chaussures', icon: Icons.ice_skating, color: Color(0xFFD4E8D5)),
    const Category(id: 3, name: 'Electronique', icon: Icons.phone_android, color: Color(0xFFD5D9E8)),
    const Category(id: 4, name: 'Maison', icon: Icons.home_outlined, color: Color(0xFFE8D5D5)),
    const Category(id: 5, name: 'Beaute', icon: Icons.spa_outlined, color: Color(0xFFE8D5E8)),
    const Category(id: 6, name: 'Sports', icon: Icons.sports_soccer, color: Color(0xFFD5E8E8)),
    const Category(id: 7, name: 'Vehicules', icon: Icons.directions_car_outlined, color: Color(0xFFE8E2D5)),
    const Category(id: 8, name: 'Accessoires', icon: Icons.watch_outlined, color: Color(0xFFD5D5E8)),
    const Category(id: 9, name: 'Enfants', icon: Icons.child_care, color: Color(0xFFE8E8D5)),
    const Category(id: 10, name: 'Autres', icon: Icons.grid_view_rounded, color: Color(0xFFE0E0E0)),
  ];
}
