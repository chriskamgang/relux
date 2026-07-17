import 'package:flutter/material.dart';
import 'package:relux/config/theme.dart';
import 'package:relux/models/message.dart';
import 'package:relux/screens/messages/chat_screen.dart';
import 'package:timeago/timeago.dart' as timeago;

class MessagesScreen extends StatelessWidget {
  const MessagesScreen({super.key});

  List<Conversation> get _mockConversations => [
    Conversation(
      id: 1,
      otherUserId: 2,
      otherUserName: 'Aminata D.',
      productTitle: 'iPhone 14 Pro Max',
      productImage: 'https://picsum.photos/100/100?random=1',
      productPrice: 450000,
      lastMessage: 'Bonjour, est-ce que le telephone est encore disponible ?',
      lastMessageAt: DateTime.now().subtract(const Duration(minutes: 5)),
      unreadCount: 2,
      isOnline: true,
    ),
    Conversation(
      id: 2,
      otherUserId: 3,
      otherUserName: 'Moussa K.',
      productTitle: 'Nike Air Max 90',
      productImage: 'https://picsum.photos/100/100?random=2',
      productPrice: 35000,
      lastMessage: 'Je peux faire 30 000 FCFA, dernier prix ?',
      lastMessageAt: DateTime.now().subtract(const Duration(hours: 1)),
      unreadCount: 0,
      isOnline: false,
    ),
    Conversation(
      id: 3,
      otherUserId: 4,
      otherUserName: 'Fatou S.',
      productTitle: 'Robe Wax Africaine',
      productImage: 'https://picsum.photos/100/100?random=3',
      productPrice: 15000,
      lastMessage: 'D\'accord, je passe la chercher demain a 14h',
      lastMessageAt: DateTime.now().subtract(const Duration(hours: 3)),
      unreadCount: 1,
      isOnline: true,
    ),
    Conversation(
      id: 4,
      otherUserId: 5,
      otherUserName: 'Ibrahim M.',
      productTitle: 'Samsung Galaxy S24',
      productImage: 'https://picsum.photos/100/100?random=4',
      productPrice: 380000,
      lastMessage: 'Merci pour la transaction !',
      lastMessageAt: DateTime.now().subtract(const Duration(days: 1)),
      unreadCount: 0,
      isOnline: false,
    ),
    Conversation(
      id: 5,
      otherUserId: 6,
      otherUserName: 'Awa N.',
      productTitle: 'Sac a main',
      productImage: 'https://picsum.photos/100/100?random=5',
      productPrice: 85000,
      lastMessage: 'Vous livrez a Douala ?',
      lastMessageAt: DateTime.now().subtract(const Duration(days: 2)),
      unreadCount: 0,
      isOnline: false,
    ),
  ];

  @override
  Widget build(BuildContext context) {
    timeago.setLocaleMessages('fr', timeago.FrMessages());
    final conversations = _mockConversations;

    return Scaffold(
      backgroundColor: ReluxTheme.white,
      appBar: AppBar(
        title: const Text('Messages'),
        actions: [
          IconButton(
            icon: const Icon(Icons.search, size: 22),
            onPressed: () {},
          ),
        ],
      ),
      body: conversations.isEmpty
          ? _emptyState()
          : ListView.separated(
              padding: const EdgeInsets.symmetric(vertical: 8),
              itemCount: conversations.length,
              separatorBuilder: (_, _) => const Padding(
                padding: EdgeInsets.only(left: 80),
                child: Divider(height: 1),
              ),
              itemBuilder: (context, index) {
                final conv = conversations[index];
                return _conversationTile(context, conv);
              },
            ),
    );
  }

  Widget _conversationTile(BuildContext context, Conversation conv) {
    return InkWell(
      onTap: () {
        Navigator.push(
          context,
          MaterialPageRoute(builder: (_) => ChatScreen(conversation: conv)),
        );
      },
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
        child: Row(
          children: [
            // Avatar
            Stack(
              children: [
                CircleAvatar(
                  radius: 28,
                  backgroundColor: ReluxTheme.grey200,
                  child: Text(
                    conv.otherUserName[0],
                    style: const TextStyle(
                      fontSize: 20,
                      fontWeight: FontWeight.w600,
                      color: ReluxTheme.grey700,
                    ),
                  ),
                ),
                if (conv.isOnline)
                  Positioned(
                    right: 0,
                    bottom: 0,
                    child: Container(
                      width: 14,
                      height: 14,
                      decoration: BoxDecoration(
                        color: ReluxTheme.success,
                        shape: BoxShape.circle,
                        border: Border.all(color: Colors.white, width: 2),
                      ),
                    ),
                  ),
              ],
            ),
            const SizedBox(width: 14),
            // Content
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Expanded(
                        child: Text(
                          conv.otherUserName,
                          style: TextStyle(
                            fontSize: 15,
                            fontWeight: conv.unreadCount > 0 ? FontWeight.w700 : FontWeight.w500,
                            color: ReluxTheme.black,
                          ),
                        ),
                      ),
                      Text(
                        timeago.format(conv.lastMessageAt, locale: 'fr'),
                        style: TextStyle(
                          fontSize: 12,
                          color: conv.unreadCount > 0 ? ReluxTheme.primaryGold : ReluxTheme.grey500,
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 2),
                  if (conv.productTitle != null)
                    Text(
                      conv.productTitle!,
                      style: const TextStyle(fontSize: 12, color: ReluxTheme.primaryGold, fontWeight: FontWeight.w500),
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                    ),
                  const SizedBox(height: 2),
                  Row(
                    children: [
                      Expanded(
                        child: Text(
                          conv.lastMessage,
                          style: TextStyle(
                            fontSize: 13,
                            color: conv.unreadCount > 0 ? ReluxTheme.black : ReluxTheme.grey600,
                            fontWeight: conv.unreadCount > 0 ? FontWeight.w500 : FontWeight.w400,
                          ),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                      ),
                      if (conv.unreadCount > 0)
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                          decoration: BoxDecoration(
                            color: ReluxTheme.primaryGold,
                            borderRadius: BorderRadius.circular(10),
                          ),
                          child: Text(
                            '${conv.unreadCount}',
                            style: const TextStyle(color: Colors.white, fontSize: 11, fontWeight: FontWeight.w600),
                          ),
                        ),
                    ],
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _emptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Container(
            width: 100,
            height: 100,
            decoration: BoxDecoration(
              color: ReluxTheme.lightGold.withValues(alpha: 0.3),
              shape: BoxShape.circle,
            ),
            child: const Icon(Icons.chat_bubble_outline_rounded, size: 48, color: ReluxTheme.primaryGold),
          ),
          const SizedBox(height: 24),
          const Text('Pas encore de messages', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w600)),
          const SizedBox(height: 8),
          Text(
            'Vos conversations avec les\nacheteurs et vendeurs apparaitront ici',
            textAlign: TextAlign.center,
            style: TextStyle(fontSize: 14, color: ReluxTheme.grey500, height: 1.4),
          ),
        ],
      ),
    );
  }
}
