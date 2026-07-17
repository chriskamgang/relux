import 'package:flutter/material.dart';
import 'package:smooth_page_indicator/smooth_page_indicator.dart';
import 'package:relux/config/theme.dart';
import 'package:relux/widgets/relux_logo.dart';

class OnboardingScreen extends StatefulWidget {
  const OnboardingScreen({super.key});

  @override
  State<OnboardingScreen> createState() => _OnboardingScreenState();
}

class _OnboardingScreenState extends State<OnboardingScreen>
    with TickerProviderStateMixin {
  final PageController _pageController = PageController();
  int _currentPage = 0;

  final List<OnboardingPage> _pages = [
    OnboardingPage(
      title: 'Bienvenue sur Relux',
      subtitle:
          'La marketplace N\u00b01 en Afrique pour acheter et vendre tout type de produits entre particuliers.',
      gradient: [Color(0xFF7B3FA0), Color(0xFF2B2D6E)],
      bgGradient: [Color(0xFFF0EDF8), Color(0xFFE8E0F0)],
      illustration: Icons.storefront_rounded,
      showLogo: true,
    ),
    OnboardingPage(
      title: 'Vendez facilement',
      subtitle:
          'Prenez une photo, fixez votre prix et publiez votre annonce en quelques secondes. C\'est gratuit !',
      gradient: [Color(0xFF00C853), Color(0xFF00875A)],
      bgGradient: [Color(0xFFE8F5E9), Color(0xFFC8E6C9)],
      illustration: Icons.camera_alt_rounded,
    ),
    OnboardingPage(
      title: 'Paiement securise',
      subtitle:
          'Mobile Money, Orange Money, Wave, carte bancaire... Payez comme vous voulez, en toute securite.',
      gradient: [Color(0xFF7C4DFF), Color(0xFF536DFE)],
      bgGradient: [Color(0xFFEDE7F6), Color(0xFFD1C4E9)],
      illustration: Icons.account_balance_wallet_rounded,
    ),
    OnboardingPage(
      title: 'Livraison partout',
      subtitle:
          'Livraison a domicile, point de retrait ou remise en main propre. Choisissez ce qui vous convient.',
      gradient: [Color(0xFFFF5252), Color(0xFFD32F2F)],
      bgGradient: [Color(0xFFFFEBEE), Color(0xFFFFCDD2)],
      illustration: Icons.delivery_dining_rounded,
    ),
  ];

  @override
  void dispose() {
    _pageController.dispose();
    super.dispose();
  }

  void _nextPage() {
    if (_currentPage < _pages.length - 1) {
      _pageController.nextPage(
        duration: const Duration(milliseconds: 400),
        curve: Curves.easeInOut,
      );
    } else {
      _goToAuth();
    }
  }

  void _goToAuth() {
    Navigator.of(context).pushReplacementNamed('/login');
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: AnimatedContainer(
        duration: const Duration(milliseconds: 400),
        decoration: BoxDecoration(
          gradient: LinearGradient(
            colors: _pages[_currentPage].bgGradient,
            begin: Alignment.topCenter,
            end: Alignment.bottomCenter,
          ),
        ),
        child: SafeArea(
          child: Column(
            children: [
              // Skip button
              Align(
                alignment: Alignment.topRight,
                child: Padding(
                  padding: const EdgeInsets.all(16),
                  child: TextButton(
                    onPressed: _goToAuth,
                    style: TextButton.styleFrom(
                      backgroundColor: Colors.white.withValues(alpha: 0.7),
                      padding: const EdgeInsets.symmetric(
                          horizontal: 20, vertical: 8),
                      shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(20)),
                    ),
                    child: const Text(
                      'Passer',
                      style: TextStyle(
                        color: ReluxTheme.grey700,
                        fontSize: 14,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                  ),
                ),
              ),

              // Pages
              Expanded(
                child: PageView.builder(
                  controller: _pageController,
                  itemCount: _pages.length,
                  onPageChanged: (index) {
                    setState(() => _currentPage = index);
                  },
                  itemBuilder: (context, index) {
                    return _buildPage(_pages[index]);
                  },
                ),
              ),

              // Indicator + Button
              Container(
                padding: const EdgeInsets.fromLTRB(24, 0, 24, 40),
                child: Column(
                  children: [
                    SmoothPageIndicator(
                      controller: _pageController,
                      count: _pages.length,
                      effect: ExpandingDotsEffect(
                        activeDotColor: _pages[_currentPage].gradient[0],
                        dotColor: Colors.white.withValues(alpha: 0.5),
                        dotHeight: 10,
                        dotWidth: 10,
                        expansionFactor: 3,
                        spacing: 8,
                      ),
                    ),
                    const SizedBox(height: 32),
                    SizedBox(
                      width: double.infinity,
                      height: 58,
                      child: ElevatedButton(
                        onPressed: _nextPage,
                        style: ElevatedButton.styleFrom(
                          backgroundColor: Colors.white,
                          foregroundColor: _pages[_currentPage].gradient[0],
                          elevation: 8,
                          shadowColor:
                              _pages[_currentPage].gradient[0].withValues(alpha: 0.3),
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(18),
                          ),
                        ),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            Text(
                              _currentPage == _pages.length - 1
                                  ? 'Commencer'
                                  : 'Suivant',
                              style: TextStyle(
                                fontSize: 17,
                                fontWeight: FontWeight.w700,
                                color: _pages[_currentPage].gradient[1],
                              ),
                            ),
                            const SizedBox(width: 8),
                            Icon(
                              _currentPage == _pages.length - 1
                                  ? Icons.rocket_launch_rounded
                                  : Icons.arrow_forward_rounded,
                              size: 20,
                              color: _pages[_currentPage].gradient[1],
                            ),
                          ],
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildPage(OnboardingPage page) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 32),
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          // Logo on first page
          if (page.showLogo) ...[
            const ReluxLogo(size: 1.0),
            const SizedBox(height: 40),
          ],

          // Illustration circle
          if (!page.showLogo) ...[
            Container(
              width: 180,
              height: 180,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                color: Colors.white.withValues(alpha: 0.5),
              ),
              child: Center(
                child: Container(
                  width: 130,
                  height: 130,
                  decoration: BoxDecoration(
                    shape: BoxShape.circle,
                    gradient: LinearGradient(
                      colors: page.gradient,
                      begin: Alignment.topLeft,
                      end: Alignment.bottomRight,
                    ),
                    boxShadow: [
                      BoxShadow(
                        color: page.gradient[0].withValues(alpha: 0.4),
                        blurRadius: 30,
                        offset: const Offset(0, 10),
                      ),
                    ],
                  ),
                  child: Icon(
                    page.illustration,
                    size: 60,
                    color: Colors.white,
                  ),
                ),
              ),
            ),
            const SizedBox(height: 48),
          ],

          // Title
          Text(
            page.title,
            textAlign: TextAlign.center,
            style: TextStyle(
              fontSize: 30,
              fontWeight: FontWeight.w800,
              color: ReluxTheme.black,
              height: 1.2,
            ),
          ),
          const SizedBox(height: 16),

          // Subtitle
          Text(
            page.subtitle,
            textAlign: TextAlign.center,
            style: TextStyle(
              fontSize: 16,
              color: ReluxTheme.grey700,
              height: 1.6,
            ),
          ),
        ],
      ),
    );
  }
}

class OnboardingPage {
  final String title;
  final String subtitle;
  final List<Color> gradient;
  final List<Color> bgGradient;
  final IconData illustration;
  final bool showLogo;

  OnboardingPage({
    required this.title,
    required this.subtitle,
    required this.gradient,
    required this.bgGradient,
    required this.illustration,
    this.showLogo = false,
  });
}
