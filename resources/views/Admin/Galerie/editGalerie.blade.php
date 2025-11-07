<div class="modal fade" id="ModalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Modification</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('update-Galerie') }}" data-toggle="validator" role="form"
                    method="POST" enctype="multipart/form-data">
                    @csrf

                    @method('PUT')
                   <div class="container">
                        <div class="row ">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="control-label" for="galerieImage">Image<span
                                            class="text-danger">*</span></label>
                                    <input type="file" id="galerieImage" class="form-control" value=""
                                        name="galerieImage" style="height:43px;" required />
                                        <input type="hidden" id="id" name="id" />
                                </div>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="control-label" for="nomImage">Nom de l'image<span
                                            class="text-danger">*</span></label>
                                    <input type="text" id="nomImage" class="form-control" value=""
                                        name="nomImage" style="height:43px;" required />
                                </div>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="control-label" for="nomCategorie">Nom de l'image<span
                                            class="text-danger">*</span></label>
                                    <select class="form-control" id="nomCategorie" value=""
                                        name="idCategorieProduit" style=" height:43px;">
                                        <option selected>Choose a category</option>
                                        @foreach ($category as $key)
                                            <option value="{{ $key->id }}">{{ $key->nomCategorie }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-success">Enregistrer</button>
            </div>
            </form>
        </div>
    </div>
</div><!-- End Basic Modal-->
