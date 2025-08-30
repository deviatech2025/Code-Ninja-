<div class="col">
                  <div class="card">
                     <div class="card-body">
                        <h5 class="card-title">Modifier un gaz</h5>
                        <form action="/gaz/update" method="post">
                            <input type="hidden" name="id" value="<?= $gaz['id']?>" class="form-control">
                           <div class="row mb-3">
                              <label for="name" class="col-sm-2 col-form-label">Nom du Gaz</label>
                              <div class="col-sm-10"> <input type="text" name="name" id="name" class="form-control" value="<?= $gaz['name']?>" required></div>
                           </div>
                       
                           <div class="row mb-3">
                              <label for="path" class="col-sm-2 col-form-label">Logo</label>
                              <div class="col-sm-10"> <input class="form-control" type="file" id="path" name="path" accept="image/*" value="<?= $gaz['path']?>" required></div>
                           </div>
                        
                        <div class="row mb-3">
                           <label for="price" class="col-sm-2 col-form-label">Description</label>
                           <div class="col-sm-10"> <textarea name="description" id="description" class="form-control" cols="30" rows="5" value="<?= $gaz['description']?>" required></textarea></div>
                        </div>
                           <div class="row mb-3">
                              <label class="col-sm-2 col-form-label">Enregistrer</label>
                              <div class="col-sm-10"> <button type="submit" class="btn btn-primary">Enregistrer</button></div>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>