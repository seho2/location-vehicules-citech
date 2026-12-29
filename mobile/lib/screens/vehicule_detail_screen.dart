import 'package:flutter/material.dart';

import '../api.dart';
import 'demande_location_screen.dart';

class VehiculeDetailScreen extends StatefulWidget {
  final int vehiculeId;

  const VehiculeDetailScreen({super.key, required this.vehiculeId});

  @override
  State<VehiculeDetailScreen> createState() => _VehiculeDetailScreenState();
}

class _VehiculeDetailScreenState extends State<VehiculeDetailScreen> {
  Vehicule? _vehicule;
  bool _chargement = true;
  String? _erreur;

  @override
  void initState() {
    super.initState();
    _charger();
  }

  Future<void> _charger() async {
    setState(() {
      _chargement = true;
      _erreur = null;
    });
    try {
      final res = await Api.get('/vehicules/${widget.vehiculeId}');
      if (!mounted) return;
      setState(() => _vehicule = Vehicule.fromJson(Map<String, dynamic>.from(res)));
    } catch (e) {
      if (mounted) setState(() => _erreur = e.toString());
    } finally {
      if (mounted) setState(() => _chargement = false);
    }
  }

  Future<void> _louer() async {
    final v = _vehicule!;
    final resultat = await Navigator.of(context).push<bool>(
      MaterialPageRoute(builder: (_) => DemandeLocationScreen(vehicule: v)),
    );
    if (resultat == true && mounted) {
      Navigator.of(context).pop(true);
    }
  }

  Widget _ligne(String label, String valeur) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 6),
      child: Row(
        children: [
          Expanded(child: Text(label, style: const TextStyle(color: Colors.grey))),
          Text(valeur, style: const TextStyle(fontWeight: FontWeight.w600)),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final v = _vehicule;
    return Scaffold(
      appBar: AppBar(title: Text(v?.nomComplet ?? 'Détail de la voiture')),
      body: _chargement
          ? const Center(child: CircularProgressIndicator())
          : _erreur != null
              ? Center(child: Text(_erreur!))
              : v == null
                  ? const Center(child: Text('Voiture introuvable.'))
                  : ListView(
                      children: [
                        if (v.photoUrl != null && v.photoUrl!.isNotEmpty)
                          Image.network(
                            v.photoUrl!,
                            height: 220,
                            width: double.infinity,
                            fit: BoxFit.cover,
                            errorBuilder: (_, __, ___) => Container(
                              height: 220,
                              color: const Color(0xFFE5E7EB),
                              child: const Icon(Icons.directions_car, size: 64, color: Colors.grey),
                            ),
                          )
                        else
                          Container(
                            height: 220,
                            color: const Color(0xFFE5E7EB),
                            child: const Icon(Icons.directions_car, size: 64, color: Colors.grey),
                          ),
                        Padding(
                          padding: const EdgeInsets.all(20),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(v.nomComplet, style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold)),
                              const SizedBox(height: 4),
                              Text(formatMontant(v.prix), style: const TextStyle(fontSize: 18, color: Color(0xFF2563EB), fontWeight: FontWeight.bold)),
                              const SizedBox(height: 4),
                              const Text('par jour', style: TextStyle(color: Colors.grey)),
                              const Divider(height: 32),
                              _ligne('Catégorie', v.categorieLibelle ?? '-'),
                              _ligne('Immatriculation', v.immatriculation),
                              _ligne('Année', '${v.annee}'),
                              _ligne('Carburant', v.carburant),
                              _ligne('Boîte de vitesses', v.boite),
                              _ligne('Nombre de places', '${v.nbPlaces}'),
                              _ligne('Statut', v.statut),
                              const SizedBox(height: 28),
                              SizedBox(
                                width: double.infinity,
                                child: FilledButton.icon(
                                  onPressed: v.statut == 'disponible' ? _louer : null,
                                  icon: const Icon(Icons.key),
                                  label: const Text('Louer cette voiture'),
                                  style: FilledButton.styleFrom(padding: const EdgeInsets.symmetric(vertical: 14)),
                                ),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
    );
  }
}
