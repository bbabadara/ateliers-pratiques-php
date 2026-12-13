# Quiz — Atelier 20 : Upload de fichiers

## Questions

**Q1.** Quel superglobal contient les informations sur les fichiers uploadés ?
- [ ] `$_POST`
- [ ] `$_GET`
- [ ] `$_FILES`
- [ ] `$_UPLOAD`

**Q2.** Quel attribut HTML est obligatoire dans un formulaire d'upload ?
- [ ] `method="post"`
- [ ] `enctype="multipart/form-data"`
- [ ] `action="upload.php"`
- [ ] `name="file"`

**Q3.** Quelle fonction déplace un fichier uploadé depuis son emplacement temporaire vers un dossier permanent ?
- [ ] `move_file()`
- [ ] `upload_file()`
- [ ] `move_uploaded_file()`
- [ ] `copy_file()`

**Q4.** Quelle fonction vérifie le type MIME réel d'un fichier ?
- [ ] `pathinfo()`
- [ ] `finfo()`
- [ ] `mime_type()`
- [ ] `file_type()`

**Q5.** Pourquoi ne doit-on pas se fier uniquement à l'extension d'un fichier uploadé ?
- [ ] L'extension peut être facilement modifiée par l'utilisateur
- [ ] L'extension est toujours en majuscules
- [ ] L'extension n'est pas stockée dans `$_FILES`
- [ ] L'extension ralentit l'upload

---

## Corrigé

| Question | Réponse | Explication |
|----------|---------|-------------|
| Q1 | **c)** `$_FILES` | Contient les informations sur les fichiers uploadés |
| Q2 | **b)** `enctype="multipart/form-data"` | Indispensable pour envoyer des fichiers via un formulaire |
| Q3 | **c)** `move_uploaded_file()` | Déplace un fichier uploadé depuis son emplacement temporaire |
| Q4 | **b)** `finfo()` | Détermine le type MIME réel d'un fichier |
| Q5 | **a)** L'extension peut être facilement modifiée par l'utilisateur | Un fichier malveillant peut avoir une extension `.jpg` mais être un script PHP |

**Score :** 5/5 = Maîtrise de l'upload de fichiers PHP