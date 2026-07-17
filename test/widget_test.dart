import 'package:flutter_test/flutter_test.dart';
import 'package:relux/main.dart';

void main() {
  testWidgets('App launches', (WidgetTester tester) async {
    await tester.pumpWidget(const ReluxApp());
    expect(find.text('Bienvenue sur Relux'), findsOneWidget);
  });
}
