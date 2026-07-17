import 'package:flutter/material.dart';
import 'package:relux/config/theme.dart';
import 'package:relux/models/message.dart';

class ChatScreen extends StatefulWidget {
  final Conversation conversation;

  const ChatScreen({super.key, required this.conversation});

  @override
  State<ChatScreen> createState() => _ChatScreenState();
}

class _ChatScreenState extends State<ChatScreen> {
  final _messageController = TextEditingController();
  final _scrollController = ScrollController();

  final List<Message> _messages = [];

  @override
  void initState() {
    super.initState();
    _messages.addAll([
      Message(
        id: 1,
        conversationId: widget.conversation.id,
        senderId: widget.conversation.otherUserId,
        content: 'Bonjour ! Est-ce que cet article est encore disponible ?',
        createdAt: DateTime.now().subtract(const Duration(hours: 2)),
      ),
      Message(
        id: 2,
        conversationId: widget.conversation.id,
        senderId: 0, // current user
        content: 'Oui, il est toujours disponible !',
        createdAt: DateTime.now().subtract(const Duration(hours: 1, minutes: 50)),
        isRead: true,
      ),
      Message(
        id: 3,
        conversationId: widget.conversation.id,
        senderId: widget.conversation.otherUserId,
        content: 'Super ! Quel est votre dernier prix ?',
        createdAt: DateTime.now().subtract(const Duration(hours: 1, minutes: 30)),
      ),
      Message(
        id: 4,
        conversationId: widget.conversation.id,
        senderId: 0,
        content: 'Le prix affiche est deja un bon prix, mais je peux faire un petit effort.',
        createdAt: DateTime.now().subtract(const Duration(hours: 1)),
        isRead: true,
      ),
      Message(
        id: 5,
        conversationId: widget.conversation.id,
        senderId: widget.conversation.otherUserId,
        content: widget.conversation.lastMessage,
        createdAt: widget.conversation.lastMessageAt,
      ),
    ]);
  }

  @override
  void dispose() {
    _messageController.dispose();
    _scrollController.dispose();
    super.dispose();
  }

  void _sendMessage() {
    final text = _messageController.text.trim();
    if (text.isEmpty) return;

    setState(() {
      _messages.add(Message(
        id: _messages.length + 1,
        conversationId: widget.conversation.id,
        senderId: 0,
        content: text,
        createdAt: DateTime.now(),
      ));
    });
    _messageController.clear();

    Future.delayed(const Duration(milliseconds: 100), () {
      _scrollController.animateTo(
        _scrollController.position.maxScrollExtent,
        duration: const Duration(milliseconds: 300),
        curve: Curves.easeOut,
      );
    });
  }

  void _showMakeOffer() {
    final offerController = TextEditingController();
    showModalBottomSheet(
      context: context,
      backgroundColor: ReluxTheme.white,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) => Padding(
        padding: EdgeInsets.fromLTRB(24, 24, 24, MediaQuery.of(context).viewInsets.bottom + 24),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Center(
              child: Container(
                width: 40, height: 4,
                decoration: BoxDecoration(color: ReluxTheme.grey300, borderRadius: BorderRadius.circular(2)),
              ),
            ),
            const SizedBox(height: 20),
            const Text('Faire une offre', style: TextStyle(fontSize: 20, fontWeight: FontWeight.w700)),
            const SizedBox(height: 8),
            if (widget.conversation.productPrice != null)
              Text(
                'Prix demande : ${widget.conversation.productPrice!.toInt()} FCFA',
                style: TextStyle(color: ReluxTheme.grey600, fontSize: 14),
              ),
            const SizedBox(height: 20),
            TextField(
              controller: offerController,
              keyboardType: TextInputType.number,
              autofocus: true,
              decoration: const InputDecoration(
                hintText: 'Votre offre',
                suffixText: 'FCFA',
                suffixStyle: TextStyle(fontWeight: FontWeight.w600, color: ReluxTheme.primaryGold),
              ),
            ),
            const SizedBox(height: 20),
            SizedBox(
              width: double.infinity,
              height: 52,
              child: ElevatedButton(
                onPressed: () {
                  if (offerController.text.isNotEmpty) {
                    Navigator.pop(context);
                    setState(() {
                      _messages.add(Message(
                        id: _messages.length + 1,
                        conversationId: widget.conversation.id,
                        senderId: 0,
                        content: 'Je vous propose ${offerController.text} FCFA',
                        createdAt: DateTime.now(),
                        isOffer: true,
                        offerAmount: double.tryParse(offerController.text),
                      ));
                    });
                  }
                },
                child: const Text('Envoyer l\'offre'),
              ),
            ),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: ReluxTheme.offWhite,
      appBar: AppBar(
        backgroundColor: ReluxTheme.white,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back_ios_new, size: 20),
          onPressed: () => Navigator.pop(context),
        ),
        title: Row(
          children: [
            Stack(
              children: [
                CircleAvatar(
                  radius: 18,
                  backgroundColor: ReluxTheme.grey200,
                  child: Text(
                    widget.conversation.otherUserName[0],
                    style: const TextStyle(fontWeight: FontWeight.w600, color: ReluxTheme.grey700),
                  ),
                ),
                if (widget.conversation.isOnline)
                  Positioned(
                    right: 0,
                    bottom: 0,
                    child: Container(
                      width: 10,
                      height: 10,
                      decoration: BoxDecoration(
                        color: ReluxTheme.success,
                        shape: BoxShape.circle,
                        border: Border.all(color: Colors.white, width: 1.5),
                      ),
                    ),
                  ),
              ],
            ),
            const SizedBox(width: 10),
            Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  widget.conversation.otherUserName,
                  style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w600),
                ),
                if (widget.conversation.isOnline)
                  const Text('En ligne', style: TextStyle(fontSize: 11, color: ReluxTheme.success)),
              ],
            ),
          ],
        ),
        actions: [
          IconButton(icon: const Icon(Icons.more_vert, size: 22), onPressed: () {}),
        ],
      ),
      body: Column(
        children: [
          // Product info bar
          if (widget.conversation.productTitle != null)
            Container(
              color: ReluxTheme.white,
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
              child: Row(
                children: [
                  Container(
                    width: 44,
                    height: 44,
                    decoration: BoxDecoration(
                      color: ReluxTheme.grey100,
                      borderRadius: BorderRadius.circular(8),
                    ),
                    child: const Icon(Icons.image, color: ReluxTheme.grey400),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          widget.conversation.productTitle!,
                          style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w500),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                        if (widget.conversation.productPrice != null)
                          Text(
                            '${widget.conversation.productPrice!.toInt()} FCFA',
                            style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w600, color: ReluxTheme.primaryGold),
                          ),
                      ],
                    ),
                  ),
                  OutlinedButton(
                    onPressed: _showMakeOffer,
                    style: OutlinedButton.styleFrom(
                      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                      side: const BorderSide(color: ReluxTheme.primaryGold),
                    ),
                    child: const Text('Faire une offre', style: TextStyle(fontSize: 12)),
                  ),
                ],
              ),
            ),

          // Messages
          Expanded(
            child: ListView.builder(
              controller: _scrollController,
              padding: const EdgeInsets.all(16),
              itemCount: _messages.length,
              itemBuilder: (context, index) {
                final msg = _messages[index];
                final isMe = msg.senderId == 0;
                return _messageBubble(msg, isMe);
              },
            ),
          ),

          // Input
          Container(
            color: ReluxTheme.white,
            padding: EdgeInsets.fromLTRB(8, 8, 8, MediaQuery.of(context).padding.bottom + 8),
            child: Row(
              children: [
                IconButton(
                  icon: const Icon(Icons.add_circle_outline, color: ReluxTheme.grey500, size: 26),
                  onPressed: () {},
                ),
                Expanded(
                  child: Container(
                    decoration: BoxDecoration(
                      color: ReluxTheme.grey100,
                      borderRadius: BorderRadius.circular(24),
                    ),
                    child: TextField(
                      controller: _messageController,
                      decoration: const InputDecoration(
                        hintText: 'Ecrire un message...',
                        border: InputBorder.none,
                        enabledBorder: InputBorder.none,
                        focusedBorder: InputBorder.none,
                        contentPadding: EdgeInsets.symmetric(horizontal: 16, vertical: 10),
                        fillColor: Colors.transparent,
                      ),
                      maxLines: null,
                      textInputAction: TextInputAction.send,
                      onSubmitted: (_) => _sendMessage(),
                    ),
                  ),
                ),
                const SizedBox(width: 4),
                GestureDetector(
                  onTap: _sendMessage,
                  child: Container(
                    width: 44,
                    height: 44,
                    decoration: const BoxDecoration(
                      color: ReluxTheme.primaryGold,
                      shape: BoxShape.circle,
                    ),
                    child: const Icon(Icons.send_rounded, color: Colors.white, size: 20),
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _messageBubble(Message msg, bool isMe) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 8),
      child: Row(
        mainAxisAlignment: isMe ? MainAxisAlignment.end : MainAxisAlignment.start,
        children: [
          Container(
            constraints: BoxConstraints(maxWidth: MediaQuery.of(context).size.width * 0.72),
            padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
            decoration: BoxDecoration(
              color: isMe
                  ? (msg.isOffer ? ReluxTheme.lightGold : ReluxTheme.primaryGold)
                  : ReluxTheme.white,
              borderRadius: BorderRadius.only(
                topLeft: const Radius.circular(18),
                topRight: const Radius.circular(18),
                bottomLeft: Radius.circular(isMe ? 18 : 4),
                bottomRight: Radius.circular(isMe ? 4 : 18),
              ),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withValues(alpha: 0.04),
                  blurRadius: 4,
                  offset: const Offset(0, 1),
                ),
              ],
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.end,
              children: [
                if (msg.isOffer) ...[
                  Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      const Icon(Icons.local_offer_rounded, size: 14, color: ReluxTheme.primaryGold),
                      const SizedBox(width: 4),
                      Text('Offre', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w600, color: ReluxTheme.primaryGold)),
                    ],
                  ),
                  const SizedBox(height: 4),
                ],
                Text(
                  msg.content,
                  style: TextStyle(
                    fontSize: 14,
                    color: isMe && !msg.isOffer ? Colors.white : ReluxTheme.black,
                  ),
                ),
                const SizedBox(height: 4),
                Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Text(
                      '${msg.createdAt.hour.toString().padLeft(2, '0')}:${msg.createdAt.minute.toString().padLeft(2, '0')}',
                      style: TextStyle(
                        fontSize: 10,
                        color: isMe && !msg.isOffer ? Colors.white70 : ReluxTheme.grey500,
                      ),
                    ),
                    if (isMe) ...[
                      const SizedBox(width: 4),
                      Icon(
                        msg.isRead ? Icons.done_all : Icons.done,
                        size: 14,
                        color: isMe && !msg.isOffer ? Colors.white70 : ReluxTheme.grey500,
                      ),
                    ],
                  ],
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
