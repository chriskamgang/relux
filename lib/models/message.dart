class Conversation {
  final int id;
  final int otherUserId;
  final String otherUserName;
  final String? otherUserAvatar;
  final int? productId;
  final String? productTitle;
  final String? productImage;
  final double? productPrice;
  final String lastMessage;
  final DateTime lastMessageAt;
  final int unreadCount;
  final bool isOnline;

  Conversation({
    required this.id,
    required this.otherUserId,
    required this.otherUserName,
    this.otherUserAvatar,
    this.productId,
    this.productTitle,
    this.productImage,
    this.productPrice,
    required this.lastMessage,
    required this.lastMessageAt,
    this.unreadCount = 0,
    this.isOnline = false,
  });

  factory Conversation.fromJson(Map<String, dynamic> json) {
    return Conversation(
      id: json['id'],
      otherUserId: json['other_user_id'],
      otherUserName: json['other_user_name'],
      otherUserAvatar: json['other_user_avatar'],
      productId: json['product_id'],
      productTitle: json['product_title'],
      productImage: json['product_image'],
      productPrice: (json['product_price'] ?? 0).toDouble(),
      lastMessage: json['last_message'] ?? '',
      lastMessageAt: DateTime.parse(json['last_message_at']),
      unreadCount: json['unread_count'] ?? 0,
      isOnline: json['is_online'] ?? false,
    );
  }
}

class Message {
  final int id;
  final int conversationId;
  final int senderId;
  final String content;
  final String? imageUrl;
  final bool isRead;
  final DateTime createdAt;
  final bool isOffer;
  final double? offerAmount;

  Message({
    required this.id,
    required this.conversationId,
    required this.senderId,
    required this.content,
    this.imageUrl,
    this.isRead = false,
    required this.createdAt,
    this.isOffer = false,
    this.offerAmount,
  });

  factory Message.fromJson(Map<String, dynamic> json) {
    return Message(
      id: json['id'],
      conversationId: json['conversation_id'],
      senderId: json['sender_id'],
      content: json['content'] ?? '',
      imageUrl: json['image_url'],
      isRead: json['is_read'] ?? false,
      createdAt: DateTime.parse(json['created_at']),
      isOffer: json['is_offer'] ?? false,
      offerAmount: json['offer_amount']?.toDouble(),
    );
  }
}
