import 'package:flutter/material.dart';

class ReluxLogo extends StatelessWidget {
  final double size;
  final bool showTagline;
  final bool darkBackground;

  const ReluxLogo({
    super.key,
    this.size = 1.0,
    this.showTagline = false,
    this.darkBackground = false,
  });

  @override
  Widget build(BuildContext context) {
    return Column(
      mainAxisSize: MainAxisSize.min,
      children: [
        Image.asset(
          'assets/images/logo.png',
          height: 120 * size,
          fit: BoxFit.contain,
        ),
        if (showTagline) ...[
          SizedBox(height: 8 * size),
          Text(
            'Achetez \u2022 Vendez \u2022 Donnez une seconde vie',
            style: TextStyle(
              fontSize: 13 * size,
              fontWeight: FontWeight.w500,
              color: darkBackground
                  ? Colors.white.withValues(alpha: 0.7)
                  : const Color(0xFF868E96),
              letterSpacing: 1.0,
            ),
          ),
        ],
      ],
    );
  }
}

class ReluxLogoCompact extends StatelessWidget {
  final double height;

  const ReluxLogoCompact({super.key, this.height = 36});

  @override
  Widget build(BuildContext context) {
    return Image.asset(
      'assets/images/logo.png',
      height: height,
      fit: BoxFit.contain,
    );
  }
}
