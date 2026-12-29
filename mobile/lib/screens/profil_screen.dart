import 'package:flutter/material.dart';

import '../api.dart';
import 'login_screen.dart';

class ProfilScreen extends StatefulWidget {
  const ProfilScreen({super.key});

  @override
  State<ProfilScreen> createState() => _ProfilScreenState();
}

class _ProfilScreenState extends State<ProfilScreen> {
  final _formKey = GlobalKey<FormState>();
  final _nom = TextEditingController();
  final _prenom = TextEditingController();
  final _telephone = TextEditingController();
  final _email = TextEditingController();
  final _permis = TextEditingController();
  final _password = TextEditingController();
  bool _chargement = true;
  bool _enregistrement = false;
  String? _erreur;

  @override
  void initState() {
    super.initState();
    _remplir();
  }

  void _remplir() {
    final u = Session.user ?? {};
    _nom.text = '${u['nom'] ?? ''}';
    _prenom.text = '${u['prenom'] ?? ''}';
    _telephone.text = '${u['telephone'] ?? ''}';
    _email.text = '${u['email'] ?? ''}';
    _permis.text = '${u['numero_permis'] ?? ''}';
    _chargement = false;
  }

  Future<void> _enregistrer() async {
    if (!_formKey.currentState!.validate()) return;
    setState(() {
      _enregistrement = true;
      _erreur = null;
    });
    try {
      final corps = <String, dynamic>{
        'nom': _nom.text.trim(),
        'prenom': _prenom.text.trim(),
        'telephone': _telephone.text.trim(),
        'email': _email.text.trim(),
        'numero_permis': _permis.text.trim().isEmpty ? null : _permis.text.trim(),
      };
      if (_password.text.isNotEmpty) {
        corps['password'] = _password.text;
        corps['password_confirmation'] = _password.text;
      }
      final res = await Api.put('/user', corps, authentifie: true);
      await Session.enregistrer(Session.token!, Map<String, dynamic>.from(res));
      if (!mounted) return;
      setState(() => _password.clear());
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Profil mis à jour.')));
    } catch (e) {
      setState(() => _erreur = e.toString());
    } finally {
      if (mounted) setState(() => _enregistrement = false);
    }
  }

  Future<void> _deconnexion() async {
    try {
      await Api.post('/logout', {}, authentifie: true);
    } catch (_) {}
    await Session.deconnecter();
    if (!mounted) return;
    Navigator.of(context).pushAndRemoveUntil(
      MaterialPageRoute(builder: (_) => const LoginScreen()),
      (route) => false,
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_chargement) {
      return const Scaffold(body: Center(child: CircularProgressIndicator()));
    }
    return Scaffold(
      appBar: AppBar(title: const Text('Mon profil')),
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(20),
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
                  decoration: const InputDecoration(labelText: 'Nouveau mot de passe (facultatif)'),
                ),
                const SizedBox(height: 20),
                FilledButton(
                  onPressed: _enregistrement ? null : _enregistrer,
                  style: FilledButton.styleFrom(padding: const EdgeInsets.symmetric(vertical: 14)),
                  child: _enregistrement
                      ? const SizedBox(height: 20, width: 20, child: CircularProgressIndicator(strokeWidth: 2))
                      : const Text('Enregistrer les modifications'),
                ),
                const SizedBox(height: 12),
                OutlinedButton.icon(
                  onPressed: _deconnexion,
                  icon: const Icon(Icons.logout, color: Colors.red),
                  label: const Text('Se déconnecter', style: TextStyle(color: Colors.red)),
                  style: OutlinedButton.styleFrom(padding: const EdgeInsets.symmetric(vertical: 14)),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
