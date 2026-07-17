class AppConstants {
  static const String appName = 'Relux';
  static const String appTagline = 'Achetez & Vendez en Afrique';
  static const String currency = 'FCFA';
  static const String apiBaseUrl = 'http://10.0.2.2:8000/api'; // Android emulator
  // static const String apiBaseUrl = 'http://localhost:8000/api'; // iOS simulator
  // static const String apiBaseUrl = 'http://YOUR_IP:8000/api'; // Real device

  static const int maxImages = 8;
  static const int minPrice = 100;
  static const double maxDistance = 50.0; // km

  static const List<String> productConditions = [
    'Neuf avec etiquette',
    'Neuf sans etiquette',
    'Tres bon etat',
    'Bon etat',
    'Satisfaisant',
  ];

  static const List<String> deliveryOptions = [
    'Livraison a domicile',
    'Point de retrait',
    'Remise en main propre',
  ];

  static const List<String> paymentMethods = [
    'Mobile Money',
    'Orange Money',
    'Wave',
    'Carte bancaire',
    'Paiement a la livraison',
  ];

  static const List<Map<String, dynamic>> categories = [
    {'id': 1, 'name': 'Vetements', 'icon': 'shirt'},
    {'id': 2, 'name': 'Chaussures', 'icon': 'shoe'},
    {'id': 3, 'name': 'Electronique', 'icon': 'phone'},
    {'id': 4, 'name': 'Maison', 'icon': 'home'},
    {'id': 5, 'name': 'Beaute', 'icon': 'sparkles'},
    {'id': 6, 'name': 'Sports', 'icon': 'sports'},
    {'id': 7, 'name': 'Vehicules', 'icon': 'car'},
    {'id': 8, 'name': 'Accessoires', 'icon': 'watch'},
    {'id': 9, 'name': 'Enfants', 'icon': 'child'},
    {'id': 10, 'name': 'Autres', 'icon': 'more'},
  ];
}
