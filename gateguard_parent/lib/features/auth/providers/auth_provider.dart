import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../data/auth_service.dart';

// Service provider
final authServiceProvider = Provider<AuthService>((_) => AuthService());

// Auth state: null = logged out, String = token
class AuthNotifier extends AsyncNotifier<String?> {
  @override
  Future<String?> build() async {
    // Rehydrate stored token on cold start
    return ref.read(authServiceProvider).getToken();
  }

  Future<void> sendOtp(String email) async {
    await ref.read(authServiceProvider).sendOtp(email);
  }

  Future<void> verifyOtp(String email, String code) async {
    state = const AsyncLoading();
    state = await AsyncValue.guard(() async {
      final data = await ref.read(authServiceProvider).verifyOtp(email, code);
      return data['token'] as String;
    });
  }

  Future<void> logout() async {
    await ref.read(authServiceProvider).logout();
    state = const AsyncData(null);
  }
}

final authProvider =
    AsyncNotifierProvider<AuthNotifier, String?>(AuthNotifier.new);