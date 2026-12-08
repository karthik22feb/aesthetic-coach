import 'dart:convert';
import 'dart:typed_data';

import 'package:aesthetic_coach/app/app.dart';
import 'package:aesthetic_coach/core/di/network_providers.dart';
import 'package:aesthetic_coach/core/storage/secure_token_storage.dart';
import 'package:dio/dio.dart';
import 'package:flutter/widgets.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_test/flutter_test.dart';

/// Sprint 2, Task 11: signup to Home through the app's real screens,
/// router, notifiers, repositories, API clients, Dio instance and
/// AuthInterceptor. Only the network transport and the secure-storage
/// platform channel are faked.
///
/// Goal creation and the notification-permission request keep their
/// shipped stand-in bindings, so neither reaches the network.
///
/// Response bodies mirror the backend's ApiResponse envelope,
/// UserResource and ProfileResource. This does not run against a real
/// backend, so it cannot detect the backend drifting from those shapes.
class _FakeBackend implements HttpClientAdapter {
  _FakeBackend({required this.emailVerified});

  final bool emailVerified;
  final List<RequestOptions> requests = [];

  List<String> get calls => [
    for (final request in requests) '${request.method} ${request.uri.path}',
  ];

  @override
  Future<ResponseBody> fetch(
    RequestOptions options,
    Stream<Uint8List>? requestStream,
    Future<void>? cancelFuture,
  ) async {
    requests.add(options);
    final user = {
      'id': '1',
      'name': 'Priya Shah',
      'email': 'priya@example.com',
      'emailVerified': emailVerified,
    };

    return switch ('${options.method} ${options.uri.path}') {
      'POST /api/v1/auth/register' => _json(201, {
        'user': user,
        'accessToken': 'access-token-1',
        'refreshToken': 'refresh-token-1',
        'expiresIn': 900,
      }),
      'PATCH /api/v1/me' => _json(200, {
        ...user,
        'timezone': 'Asia/Kolkata',
        'unitPreference': 'metric',
        'dateOfBirth': null,
        'sex': null,
        'heightCm': null,
        'dietaryRestrictions': <String>[],
      }),
      _ => ResponseBody.fromString('Not found', 404),
    };
  }

  ResponseBody _json(int status, Map<String, dynamic> data) =>
      ResponseBody.fromString(
        jsonEncode({'data': data, 'apiVersion': '1'}),
        status,
        headers: {
          Headers.contentTypeHeader: [Headers.jsonContentType],
        },
      );

  @override
  void close({bool force = false}) {}
}

class _InMemoryStore implements TokenKeyValueStore {
  final Map<String, String> values = {};

  @override
  Future<void> write(String key, String value) async => values[key] = value;

  @override
  Future<String?> read(String key) async => values[key];

  @override
  Future<void> delete(String key) async => values.remove(key);
}

void main() {
  Future<void> tapKey(WidgetTester tester, String key) async {
    final finder = find.byKey(Key(key));
    await tester.ensureVisible(finder);
    await tester.pumpAndSettle();
    await tester.tap(finder);
    await tester.pumpAndSettle();
  }

  // A real new registration is always unverified; the verified case covers
  // the documented acceptance scenario and the AI step's deferred state.
  for (final (emailVerified, coachStateKey) in const [
    (false, 'onboarding_meet_coach_verification_required_text'),
    (true, 'onboarding_meet_coach_deferred_text'),
  ]) {
    testWidgets(
      'signup to Home with the AI step deferred (emailVerified: $emailVerified)',
      (tester) async {
        final backend = _FakeBackend(emailVerified: emailVerified);
        final store = _InMemoryStore();
        final container = ProviderContainer(
          overrides: [
            secureTokenStorageProvider.overrideWithValue(
              SecureTokenStorage(store: store),
            ),
          ],
        );
        addTearDown(container.dispose);
        // Swap only the transport, keeping the real Dio and interceptor.
        container.read(dioProvider).httpClientAdapter = backend;

        await tester.pumpWidget(
          UncontrolledProviderScope(
            container: container,
            child: const AestheticCoachApp(),
          ),
        );
        await tester.pumpAndSettle();

        await tapKey(tester, 'login_signup_link');
        await tester.enterText(
          find.byKey(const Key('signup_name_field')),
          'Priya Shah',
        );
        await tester.enterText(
          find.byKey(const Key('signup_email_field')),
          'priya@example.com',
        );
        await tester.enterText(
          find.byKey(const Key('signup_password_field')),
          'correct-horse-battery1',
        );
        await tester.enterText(
          find.byKey(const Key('signup_confirm_password_field')),
          'correct-horse-battery1',
        );
        await tapKey(tester, 'signup_submit_button');

        await tester.enterText(
          find.byKey(const Key('onboarding_timezone_field')),
          'Asia/Kolkata',
        );
        await tapKey(tester, 'onboarding_profile_basics_continue_button');
        await tapKey(tester, 'onboarding_goal_option_strength');
        await tapKey(tester, 'onboarding_goal_selection_continue_button');
        await tapKey(tester, 'onboarding_experience_option_beginner');
        await tapKey(tester, 'onboarding_experience_level_continue_button');

        expect(find.byKey(Key(coachStateKey)), findsOneWidget);
        expect(
          find.byKey(const Key('onboarding_meet_coach_generating_text')),
          findsNothing,
        );
        await tapKey(tester, 'onboarding_meet_coach_continue_button');
        await tapKey(
          tester,
          'onboarding_notification_permission_enable_button',
        );

        expect(find.byKey(const Key('home_screen_content')), findsOneWidget);

        // The whole flow makes exactly these calls: no AI generation, no
        // coach conversation, no goal and no device registration.
        expect(backend.calls, [
          'POST /api/v1/auth/register',
          'PATCH /api/v1/me',
        ]);
        expect(
          backend.requests.last.headers['Authorization'],
          'Bearer access-token-1',
        );
        expect(backend.requests.last.data, {
          'timezone': 'Asia/Kolkata',
          'unitPreference': 'metric',
          'dateOfBirth': null,
          'sex': null,
          'heightCm': null,
        });
        expect(store.values.values, ['refresh-token-1']);
      },
    );
  }
}
