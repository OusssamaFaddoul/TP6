<div class="mb-3">
    <label>Titre</label>
    <input type="text" name="titre" class="form-control"
        value="{{ old('titre', $annonce->titre ?? '') }}">
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control">{{ old('description', $annonce->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Type</label>
    <select name="type" class="form-control">
        @foreach(['Appartement','Maison','Villa','Magasin','Terrain'] as $type)
            <option value="{{ $type }}"
                {{ old('type', $annonce->type ?? '') == $type ? 'selected' : '' }}>
                {{ $type }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Ville</label>
    <input type="text" name="ville" class="form-control"
        value="{{ old('ville', $annonce->ville ?? '') }}">
</div>

<div class="mb-3">
    <label>Superficie</label>
    <input type="number" name="superficie" class="form-control"
        value="{{ old('superficie', $annonce->superficie ?? '') }}">
</div>

<div class="mb-3">
    <label>Neuf</label>
    <select name="neuf" class="form-control">
        <option value="1" {{ old('neuf', $annonce->neuf ?? '') == 1 ? 'selected' : '' }}>Oui</option>
        <option value="0" {{ old('neuf', $annonce->neuf ?? '') == 0 ? 'selected' : '' }}>Non</option>
    </select>
</div>

<div class="mb-3">
    <label>Prix</label>
    <input type="number" name="prix" class="form-control"
        value="{{ old('prix', $annonce->prix ?? '') }}">
</div>
<div class="mb-3">
    <label>Photo</label>
    <input type="file" name="photo">
</div>