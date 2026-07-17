class Product {
  final int id;
  final String title;
  final String description;
  final double price;
  final String currency;
  final List<String> images;
  final String category;
  final String? subcategory;
  final String condition;
  final String? brand;
  final String? size;
  final String? color;
  final int sellerId;
  final String sellerName;
  final String? sellerAvatar;
  final String? sellerCity;
  final double? sellerRating;
  final int viewsCount;
  final int favoritesCount;
  final bool isFavorited;
  final bool isSold;
  final bool isReserved;
  final bool isNegotiable;
  final List<String> deliveryOptions;
  final DateTime createdAt;

  Product({
    required this.id,
    required this.title,
    required this.description,
    required this.price,
    this.currency = 'FCFA',
    required this.images,
    required this.category,
    this.subcategory,
    required this.condition,
    this.brand,
    this.size,
    this.color,
    required this.sellerId,
    required this.sellerName,
    this.sellerAvatar,
    this.sellerCity,
    this.sellerRating,
    this.viewsCount = 0,
    this.favoritesCount = 0,
    this.isFavorited = false,
    this.isSold = false,
    this.isReserved = false,
    this.isNegotiable = true,
    this.deliveryOptions = const [],
    required this.createdAt,
  });

  String get formattedPrice {
    final parts = <String>[];
    var remaining = price.toInt();
    while (remaining > 0) {
      final part = remaining % 1000;
      remaining = remaining ~/ 1000;
      if (remaining > 0) {
        parts.insert(0, part.toString().padLeft(3, '0'));
      } else {
        parts.insert(0, part.toString());
      }
    }
    if (parts.isEmpty) return '0 $currency';
    return '${parts.join(' ')} $currency';
  }

  factory Product.fromJson(Map<String, dynamic> json) {
    return Product(
      id: json['id'],
      title: json['title'],
      description: json['description'],
      price: (json['price'] ?? 0).toDouble(),
      currency: json['currency'] ?? 'FCFA',
      images: List<String>.from(json['images'] ?? []),
      category: json['category'] ?? '',
      subcategory: json['subcategory'],
      condition: json['condition'] ?? '',
      brand: json['brand'],
      size: json['size'],
      color: json['color'],
      sellerId: json['seller_id'],
      sellerName: json['seller_name'] ?? '',
      sellerAvatar: json['seller_avatar'],
      sellerCity: json['seller_city'],
      sellerRating: (json['seller_rating'] ?? 0).toDouble(),
      viewsCount: json['views_count'] ?? 0,
      favoritesCount: json['favorites_count'] ?? 0,
      isFavorited: json['is_favorited'] ?? false,
      isSold: json['is_sold'] ?? false,
      isReserved: json['is_reserved'] ?? false,
      isNegotiable: json['is_negotiable'] ?? true,
      deliveryOptions: List<String>.from(json['delivery_options'] ?? []),
      createdAt: DateTime.parse(json['created_at']),
    );
  }
}
