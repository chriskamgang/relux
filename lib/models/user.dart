class User {
  final int id;
  final String name;
  final String email;
  final String? phone;
  final String? avatar;
  final String? city;
  final String? country;
  final double rating;
  final int totalSales;
  final int totalReviews;
  final int followersCount;
  final int followingCount;
  final DateTime createdAt;
  final bool isVerified;

  User({
    required this.id,
    required this.name,
    required this.email,
    this.phone,
    this.avatar,
    this.city,
    this.country,
    this.rating = 0.0,
    this.totalSales = 0,
    this.totalReviews = 0,
    this.followersCount = 0,
    this.followingCount = 0,
    required this.createdAt,
    this.isVerified = false,
  });

  factory User.fromJson(Map<String, dynamic> json) {
    return User(
      id: json['id'],
      name: json['name'],
      email: json['email'],
      phone: json['phone'],
      avatar: json['avatar'],
      city: json['city'],
      country: json['country'],
      rating: (json['rating'] ?? 0).toDouble(),
      totalSales: json['total_sales'] ?? 0,
      totalReviews: json['total_reviews'] ?? 0,
      followersCount: json['followers_count'] ?? 0,
      followingCount: json['following_count'] ?? 0,
      createdAt: DateTime.parse(json['created_at']),
      isVerified: json['is_verified'] ?? false,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'email': email,
      'phone': phone,
      'avatar': avatar,
      'city': city,
      'country': country,
    };
  }
}
