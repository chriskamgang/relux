import 'package:flutter/material.dart';
import 'package:relux/config/theme.dart';

class ProfileScreen extends StatelessWidget {
  const ProfileScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: ReluxTheme.offWhite,
      body: CustomScrollView(
        slivers: [
          // Profile header
          SliverToBoxAdapter(
            child: Container(
              color: ReluxTheme.white,
              padding: EdgeInsets.fromLTRB(20, MediaQuery.of(context).padding.top + 16, 20, 24),
              child: Column(
                children: [
                  // Top bar
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text(
                        'Mon profil',
                        style: TextStyle(fontSize: 22, fontWeight: FontWeight.w700, color: ReluxTheme.black),
                      ),
                      IconButton(
                        icon: const Icon(Icons.settings_outlined, size: 24, color: ReluxTheme.grey700),
                        onPressed: () {},
                      ),
                    ],
                  ),
                  const SizedBox(height: 20),

                  // Avatar + Info
                  Row(
                    children: [
                      // Avatar
                      Container(
                        width: 76,
                        height: 76,
                        decoration: BoxDecoration(
                          shape: BoxShape.circle,
                          gradient: const LinearGradient(
                            colors: [ReluxTheme.primaryGold, ReluxTheme.darkGold],
                          ),
                          boxShadow: [
                            BoxShadow(
                              color: ReluxTheme.primaryGold.withValues(alpha: 0.3),
                              blurRadius: 12,
                              offset: const Offset(0, 4),
                            ),
                          ],
                        ),
                        child: const Center(
                          child: Text(
                            'CK',
                            style: TextStyle(
                              fontSize: 28,
                              fontWeight: FontWeight.w700,
                              color: Colors.white,
                            ),
                          ),
                        ),
                      ),
                      const SizedBox(width: 16),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Row(
                              children: [
                                const Text(
                                  'Chris K.',
                                  style: TextStyle(fontSize: 20, fontWeight: FontWeight.w700, color: ReluxTheme.black),
                                ),
                                const SizedBox(width: 6),
                                Container(
                                  padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                                  decoration: BoxDecoration(
                                    color: ReluxTheme.accentGreen,
                                    borderRadius: BorderRadius.circular(4),
                                  ),
                                  child: const Row(
                                    mainAxisSize: MainAxisSize.min,
                                    children: [
                                      Icon(Icons.verified, size: 12, color: Colors.white),
                                      SizedBox(width: 2),
                                      Text('Verifie', style: TextStyle(color: Colors.white, fontSize: 10, fontWeight: FontWeight.w600)),
                                    ],
                                  ),
                                ),
                              ],
                            ),
                            const SizedBox(height: 4),
                            Row(
                              children: [
                                const Icon(Icons.location_on_outlined, size: 14, color: ReluxTheme.grey500),
                                const SizedBox(width: 4),
                                Text('Douala, Cameroun', style: TextStyle(fontSize: 13, color: ReluxTheme.grey600)),
                              ],
                            ),
                            const SizedBox(height: 4),
                            Row(
                              children: [
                                const Icon(Icons.star_rounded, size: 16, color: ReluxTheme.primaryGold),
                                const SizedBox(width: 4),
                                const Text('4.8', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w600)),
                                Text(' (24 avis)', style: TextStyle(fontSize: 12, color: ReluxTheme.grey500)),
                              ],
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 20),

                  // Stats
                  Container(
                    padding: const EdgeInsets.symmetric(vertical: 16),
                    decoration: BoxDecoration(
                      color: ReluxTheme.grey100,
                      borderRadius: BorderRadius.circular(14),
                    ),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.spaceEvenly,
                      children: [
                        _stat('12', 'En vente'),
                        Container(width: 1, height: 30, color: ReluxTheme.grey300),
                        _stat('34', 'Vendus'),
                        Container(width: 1, height: 30, color: ReluxTheme.grey300),
                        _stat('156', 'Abonnes'),
                        Container(width: 1, height: 30, color: ReluxTheme.grey300),
                        _stat('89', 'Abonnements'),
                      ],
                    ),
                  ),
                  const SizedBox(height: 16),

                  // Edit profile button
                  SizedBox(
                    width: double.infinity,
                    child: OutlinedButton(
                      onPressed: () {},
                      style: OutlinedButton.styleFrom(
                        padding: const EdgeInsets.symmetric(vertical: 12),
                        side: const BorderSide(color: ReluxTheme.grey300),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                      ),
                      child: const Text(
                        'Modifier le profil',
                        style: TextStyle(color: ReluxTheme.grey700, fontWeight: FontWeight.w500),
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ),

          // Menu sections
          SliverToBoxAdapter(child: SizedBox(height: 12)),

          // My items
          SliverToBoxAdapter(
            child: _menuSection('Mes articles', [
              _menuItem(Icons.sell_outlined, 'Mes annonces', '12 articles', () {}),
              _menuItem(Icons.shopping_bag_outlined, 'Mes achats', '8 achats', () {}),
              _menuItem(Icons.archive_outlined, 'Articles vendus', '34 articles', () {}),
            ]),
          ),

          SliverToBoxAdapter(child: SizedBox(height: 12)),

          // Payments
          SliverToBoxAdapter(
            child: _menuSection('Paiements', [
              _menuItem(Icons.account_balance_wallet_outlined, 'Mon portefeuille', '125 000 FCFA', () {}, valueColor: ReluxTheme.primaryGold),
              _menuItem(Icons.payment_outlined, 'Methodes de paiement', '', () {}),
              _menuItem(Icons.receipt_long_outlined, 'Historique', '', () {}),
            ]),
          ),

          SliverToBoxAdapter(child: SizedBox(height: 12)),

          // Settings
          SliverToBoxAdapter(
            child: _menuSection('Parametres', [
              _menuItem(Icons.notifications_outlined, 'Notifications', '', () {}),
              _menuItem(Icons.lock_outline, 'Securite', '', () {}),
              _menuItem(Icons.language_outlined, 'Langue', 'Francais', () {}),
              _menuItem(Icons.help_outline, 'Centre d\'aide', '', () {}),
              _menuItem(Icons.info_outline, 'A propos', 'v1.0.0', () {}),
            ]),
          ),

          SliverToBoxAdapter(child: SizedBox(height: 12)),

          // Logout
          SliverToBoxAdapter(
            child: Container(
              color: ReluxTheme.white,
              child: ListTile(
                leading: const Icon(Icons.logout_rounded, color: ReluxTheme.error),
                title: const Text('Se deconnecter', style: TextStyle(color: ReluxTheme.error, fontWeight: FontWeight.w500)),
                onTap: () {
                  Navigator.of(context).pushReplacementNamed('/login');
                },
              ),
            ),
          ),

          SliverToBoxAdapter(child: SizedBox(height: 100)),
        ],
      ),
    );
  }

  Widget _stat(String value, String label) {
    return Column(
      children: [
        Text(value, style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w700, color: ReluxTheme.black)),
        const SizedBox(height: 2),
        Text(label, style: TextStyle(fontSize: 11, color: ReluxTheme.grey600)),
      ],
    );
  }

  Widget _menuSection(String title, List<Widget> items) {
    return Container(
      color: ReluxTheme.white,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Padding(
            padding: const EdgeInsets.fromLTRB(20, 16, 20, 8),
            child: Text(
              title,
              style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w600, color: ReluxTheme.grey700),
            ),
          ),
          ...items,
        ],
      ),
    );
  }

  Widget _menuItem(IconData icon, String title, String trailing, VoidCallback onTap, {Color? valueColor}) {
    return ListTile(
      leading: Container(
        width: 40,
        height: 40,
        decoration: BoxDecoration(
          color: ReluxTheme.grey100,
          borderRadius: BorderRadius.circular(10),
        ),
        child: Icon(icon, size: 20, color: ReluxTheme.grey700),
      ),
      title: Text(title, style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w400)),
      trailing: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          if (trailing.isNotEmpty)
            Text(trailing, style: TextStyle(fontSize: 13, color: valueColor ?? ReluxTheme.grey500)),
          const SizedBox(width: 4),
          const Icon(Icons.chevron_right, size: 20, color: ReluxTheme.grey400),
        ],
      ),
      onTap: onTap,
    );
  }
}
