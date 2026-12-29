import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';

import 'package:location_vehicules/screens/login_screen.dart';

void main() {
  testWidgets("L'écran de connexion s'affiche", (WidgetTester tester) async {
    await tester.pumpWidget(const MaterialApp(home: LoginScreen()));

    expect(find.text('Se connecter'), findsOneWidget);
    expect(find.text('Location de véhicules'), findsOneWidget);
  });
}
