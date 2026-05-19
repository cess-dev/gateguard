import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'features/auth/screens/login_screen.dart';

void main() {
  runApp(const ProviderScope(child: GateGuardApp()));
}

class GateGuardApp extends StatelessWidget {
  const GateGuardApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'GateGuard Parent',
      debugShowCheckedModeBanner: false,
      theme: ThemeData.dark().copyWith(
        scaffoldBackgroundColor: const Color(0xFF060A12),
      ),
      home: const LoginScreen(),
      routes: {
        '/home': (_) => const Scaffold(
          body: Center(
            child: Text('Home — Week 4', style: TextStyle(color: Colors.white)),
          ),
        ),
      },
    );
  }
}