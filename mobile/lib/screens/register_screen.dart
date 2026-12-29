import 'package:flutter/material.dart';

import '../api.dart';
import 'main_screen.dart';

class RegisterScreen extends StatefulWidget {
  const RegisterScreen({super.key});

  @override
  State<RegisterScreen> createState() => _RegisterScreenState();
}

class _RegisterScreenState extends State<RegisterScreen> {
  final _formKey = GlobalKey<FormState>();
  final _nom = TextEditingController();
  final _prenom = TextEditingController();
  final _telephone = TextEditingController();
  final _email = TextEditingController();
  final _permis = TextEditingController();
  final _password = TextEditingController();
  final _confirmation = TextEditingController();
  bool _chargement = false;
  String? _erreur;

  Future<void> _inscription() async {
    if (!_formKey.currentState!.validate()) return;
    setState(() {
      _chargement = true;
      _erreur = null;
    });
    try {
      final res = await Api.post('/register', {
        'nom': _nom.text.trim(),
        'prenom': _prenom.text.trim(),
        'telephone': _telephone.text.trim(),
        'email': _email.text.trim(),
        'numero_permis': _permis.text.trim().isEmpty ? null : _permis.text.trim(),
        'password': _password.text,
        'password_confirmation': _confirmation.text,
      });
      await Session.enregistrer(res['token'], Map<String, dynamic>.from(res['user']));
      if (!mounted) return;
      Navigator.of(context).pushAndRemoveUntil(
        MaterialPageRoute(builder: (_) => const MainScreen()),
        (route) => false,
      );
    } catch (e) {
      setState(() => _erreur = e.toString());
    } finally {
      if (mounted) setState(() => _chargement = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Créer un compte')),
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(24),
          child: Form(
            key: _formKey,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                if (_erreur != null)
                  Padding(
                    padding: const EdgeInsets.only(bottom: 12),
                    child: Text(_erreur!, style: const TextStyle(color: Colors.red)),
                  ),
                TextFormField(
                  controller: _nom,
                  decoration: const InputDecoration(labelText: 'Nom'),
                  validator: (v) => (v == null || v.trim().isEmpty) ? 'Nom obligatoire' : null,
                ),
                const SizedBox(height: 12),
                TextFormField(
                  controller: _prenom,
                  decoration: const InputDecoration(labelText: 'Prénom'),
                  validator: (v) => (v == null || v.trim().isEmpty) ? 'Prénom obligatoire' : null,
                ),
                const SizedBox(height: 12),
                TextFormField(
                  controller: _telephone,
                  keyboardType: TextInputType.phone,
                  decoration: const InputDecoration(labelText: 'Téléphone'),
                  validator: (v) => (v == null || v.trim().isEmpty) ? 'Téléphone obligatoire' : null,
                ),
                const SizedBox(height: 12),
                TextFormField(
                  controller: _email,
                  keyboardType: TextInputType.emailAddress,
                  decoration: const InputDecoration(labelText: 'Email'),
                  validator: (v) => (v == null || !v.contains('@')) ? 'Email valide obligatoire' : null,
                ),
                const SizedBox(height: 12),
                TextFormField(
                  controller: _permis,
                  decoration: const InputDecoration(labelText: 'Numéro de permis de conduire'),
                ),
                const SizedBox(height: 12),
                TextFormField(
                  controller: _password,
                  obscureText: true,
                  decoration: const InputDecoration(labelText: 'Mot de passe'),
                  validator: (v) => (v == null || v.length < 6) ? 'Au moins 6 caractères' : null,
                ),
                const SizedBox(height: 12),
                TextFormField(
                  controller: _confirmation,
                  obscureText: true,
                  decoration: const InputDecoration(labelText: 'Confirmer le mot de passe'),
                  validator: (v) => (v != _password.text) ? 'Les mots de passe ne correspondent pas' : null,
                ),
                const SizedBox(height: 20),
                FilledButton(
                  onPressed: _chargement ? null : _inscription,
                  style: FilledButton.styleFrom(padding: const EdgeInsets.symmetric(vertical: 14)),
                  child: _chargement
                      ? const SizedBox(height: 20, width: 20, child: CircularProgressIndicator(strokeWidth: 2))
                      : const Text("S'inscrire"),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
