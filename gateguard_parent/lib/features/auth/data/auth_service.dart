import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import '../../../core/dio_client.dart';

class AuthService {
  final _storage = const FlutterSecureStorage();
  final _dio = DioClient.instance;

  // Step 1: submit email → backend sends OTP
  Future<void> sendOtp(String email) async {
    await _dio.post('/otp/send', data: {
      'email': email,
      'channel': 'email',
    });
  }

  // Step 2: verify OTP → get token back
  Future<Map<String, dynamic>> verifyOtp(String email, String code) async {
    final response = await _dio.post('/otp/verify', data: {
      'email': email,
      'code': code,
    });
    final token = response.data['token'] as String;
    await _storage.write(key: 'auth_token', value: token);
    await _storage.write(key: 'user_email', value: email);
    return response.data;
  }

  Future<String?> getToken() => _storage.read(key: 'auth_token');

  Future<void> logout() async {
    await _dio.post('/logout');
    await _storage.deleteAll();
  }
}