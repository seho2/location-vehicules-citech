import 'package:flutter/material.dart';

import '../api.dart';
import 'vehicule_detail_screen.dart';

class VoituresScreen extends StatefulWidget {
  const VoituresScreen({super.key});

  @override
  State<VoituresScreen> createState() => _VoituresScreenState();
}

class _VoituresScreenState extends State<VoituresScreen> {
  final _recherche = TextEditingController();
  List<Vehicule> _vehicules = [];
  List<dynamic> _categories = [];
  int? _categorieId;
  bool _chargement = true;
  String? _erreur;

  @override
  void initState() {
    super.initState();
    _chargerCategories();
    _chargerVehicules();
  }

  Future<void> _chargerCategories() async {
    try {
      final res = await Api.get('/categories');
      if (mounted) setState(() => _categories = List<dynamic>.from(res));
    } catch (_) {}
  }

  Future<void> _chargerVehicules() async {
    setState(() {
      _chargement = true;
      _erreur = null;
    });
    try {
      final params = <String, String>{};
      if (_categorieId != null) params['categorie_id'] = '$_categorieId';
      if (_recherche.text.trim().isNotEmpty) params['search'] = _recherche.text.trim();
      final query = params.isEmpty ? '' : '?${Uri(queryParameters: params).query}';
      final res = await Api.get('/vehicules$query');
      if (!mounted) return;
      setState(() {
        _vehicules = List<dynamic>.from(res).map((e) => Vehicule.fromJson(Map<String, dynamic>.from(e))).toList();
      });
    } catch (e) {
      if (mounted) setState(() => _erreur = e.toString());
    } finally {
      if (mounted) setState(() => _chargement = false);
    }
  }

  Future<void> _ouvrirDetail(Vehicule vehicule) async {
    await Navigator.of(context).push(MaterialPageRoute(builder: (_) => VehiculeDetailScreen(vehiculeId: vehicule.id)));
    _chargerVehicules();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Voitures disponibles')),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.fromLTRB(16, 8, 16, 0),
            child: TextField(
              controller: _recherche,
              textInputAction: TextInputAction.search,
              onSubmitted: (_) => _chargerVehicules(),
              decoration: InputDecoration(
                hintText: 'Chercher une marque ou un modèle',
                prefixIcon: const Icon(Icons.search),
                suffixIcon: IconButton(icon: const Icon(Icons.clear), onPressed: () {
                  _recherche.clear();
                  _chargerVehicules();
                }),
              ),
            ),
          ),
          SizedBox(
            height: 56,
            child: ListView(
              scrollDirection: Axis.horizontal,
              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
              children: [
                Padding(
                  padding: const EdgeInsets.symmetric(horizontal: 4),
                  child: ChoiceChip(
                    label: const Text('Toutes'),
                    selected: _categorieId == null,
                    onSelected: (_) {
                      setState(() => _categorieId = null);
                      _chargerVehicules();
                    },
                  ),
                ),
                ..._categories.map((c) => Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 4),
                      child: ChoiceChip(
                        label: Text('${c['libelle']}'),
                        selected: _categorieId == c['id'],
                        onSelected: (_) {
                          setState(() => _categorieId = c['id']);
                          _chargerVehicules();
                        },
                      ),
                    )),
              ],
            ),
          ),
          Expanded(
            child: _chargement
                ? const Center(child: CircularProgressIndicator())
                : _erreur != null
                    ? Center(
                        child: Padding(
                          padding: const EdgeInsets.all(24),
                          child: Column(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              Text(_erreur!, textAlign: TextAlign.center),
                              const SizedBox(height: 12),
                              FilledButton(onPressed: _chargerVehicules, child: const Text('Réessayer')),
                            ],
                          ),
                        ),
                      )
                    : _vehicules.isEmpty
                        ? const Center(child: Text('Aucune voiture disponible.'))
                        : RefreshIndicator(
                            onRefresh: _chargerVehicules,
                            child: ListView.builder(
                              padding: const EdgeInsets.all(12),
                              itemCount: _vehicules.length,
                              itemBuilder: (context, i) {
                                final v = _vehicules[i];
                                return Card(
                                  clipBehavior: Clip.antiAlias,
                                  margin: const EdgeInsets.only(bottom: 12),
                                  child: InkWell(
                                    onTap: () => _ouvrirDetail(v),
                                    child: Column(
                                      crossAxisAlignment: CrossAxisAlignment.stretch,
                                      children: [
                                        _PhotoVehicule(url: v.photoUrl, height: 160),
                                        Padding(
                                          padding: const EdgeInsets.all(12),
                                          child: Row(
                                            children: [
                                              Expanded(
                                                child: Column(
                                                  crossAxisAlignment: CrossAxisAlignment.start,
                                                  children: [
                                                    Text(v.nomComplet, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                                                    const SizedBox(height: 4),
                                                    Text('${v.categorieLibelle ?? ''} · ${v.annee} · ${v.nbPlaces} places',
                                                        style: const TextStyle(color: Colors.grey, fontSize: 13)),
                                                  ],
                                                ),
                                              ),
                                              Text(formatMontant(v.prix), style: const TextStyle(fontWeight: FontWeight.bold, color: Color(0xFF2563EB))),
                                              const Text(' / jour', style: TextStyle(color: Colors.grey, fontSize: 12)),
                                            ],
                                          ),
                                        ),
                                      ],
                                    ),
                                  ),
                                );
                              },
                            ),
                          ),
          ),
        ],
      ),
    );
  }
}

class _PhotoVehicule extends StatelessWidget {
  final String? url;
  final double height;

  const _PhotoVehicule({this.url, required this.height});

  @override
  Widget build(BuildContext context) {
    if (url == null || url!.isEmpty) {
      return Container(
        height: height,
        color: const Color(0xFFE5E7EB),
        child: const Icon(Icons.directions_car, size: 56, color: Colors.grey),
      );
    }
    return Image.network(
      url!,
      height: height,
      fit: BoxFit.cover,
      errorBuilder: (_, __, ___) => Container(
        height: height,
        color: const Color(0xFFE5E7EB),
        child: const Icon(Icons.directions_car, size: 56, color: Colors.grey),
      ),
    );
  }
}
