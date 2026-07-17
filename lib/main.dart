import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:relux/config/theme.dart';
import 'package:relux/screens/onboarding/onboarding_screen.dart';
import 'package:relux/screens/auth/login_screen.dart';
import 'package:relux/screens/auth/register_screen.dart';
import 'package:relux/screens/main_navigation.dart';
import 'package:relux/screens/search/search_screen.dart';
import 'package:relux/screens/product/product_detail_screen.dart';
import 'package:relux/models/product.dart';

void main() {
  WidgetsFlutterBinding.ensureInitialized();
  SystemChrome.setSystemUIOverlayStyle(
    const SystemUiOverlayStyle(
      statusBarColor: Colors.transparent,
      statusBarIconBrightness: Brightness.dark,
      systemNavigationBarColor: Colors.white,
    ),
  );
  runApp(const ReluxApp());
}

class ReluxApp extends StatelessWidget {
  const ReluxApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Relux',
      debugShowCheckedModeBanner: false,
      theme: ReluxTheme.lightTheme,
      initialRoute: '/onboarding',
      onGenerateRoute: (settings) {
        switch (settings.name) {
          case '/onboarding':
            return MaterialPageRoute(builder: (_) => const OnboardingScreen());
          case '/login':
            return MaterialPageRoute(builder: (_) => const LoginScreen());
          case '/register':
            return MaterialPageRoute(builder: (_) => const RegisterScreen());
          case '/main':
            return MaterialPageRoute(builder: (_) => const MainNavigation());
          case '/search':
            return MaterialPageRoute(builder: (_) => const SearchScreen());
          case '/product':
            final product = settings.arguments as Product;
            return MaterialPageRoute(
              builder: (_) => ProductDetailScreen(product: product),
            );
          default:
            return MaterialPageRoute(builder: (_) => const OnboardingScreen());
        }
      },
    );
  }
}
