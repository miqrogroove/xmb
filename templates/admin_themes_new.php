<form method="post" action="<?= $full_url ?>admin/themes.php?single=submit">
 <input type="hidden" name="token" value="<?= $token ?>" />
 <div class="xmb-block-wrap admin-themes-wrap">
  <div class="xmb-grid admin-themes-new">
   <div class="row">
    <div class="label"><?= $lang['texthemename'] ?></div>
    <div class="field"><input type="text" name="namenew" maxlength=32 required=required /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['textbgcolor'] ?></div>
    <div class="field"><input type="text" name="bgcolornew" maxlength=25 /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['textaltbg1'] ?></div>
    <div class="field"><input type="text" name="altbg1new" maxlength=15 /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['textaltbg2'] ?></div>
    <div class="field"><input type="text" name="altbg2new" maxlength=15 /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['textlink'] ?></div>
    <div class="field"><input type="text" name="linknew" maxlength=15 /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['textborder'] ?></div>
    <div class="field"><input type="text" name="bordercolornew" maxlength=15 /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['textheader'] ?></div>
    <div class="field"><input type="text" name="headernew" maxlength=15 /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['textheadertext'] ?></div>
    <div class="field"><input type="text" name="headertextnew" maxlength=15" /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['texttop'] ?></div>
    <div class="field"><input type="text" name="topnew" maxlength=15 /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['textcatcolor'] ?></div>
    <div class="field"><input type="text" name="catcolornew" maxlength=15 /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['textcattextcolor'] ?></div>
    <div class="field"><input type="text" name="cattextnew" maxlength=15 /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['texttabletext'] ?></div>
    <div class="field"><input type="text" name="tabletextnew" maxlength=15 /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['texttext'] ?></div>
    <div class="field"><input type="text" name="textnew" maxlength=15 /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['textborderwidth'] ?></div>
    <div class="field"><input type="text" name="borderwidthnew" maxlength=15 size="2" /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['textwidth'] ?></div>
    <div class="field"><input type="text" name="tablewidthnew" maxlength=15 size="3" /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['textspace'] ?></div>
    <div class="field"><input type="text" name="tablespacenew" maxlength=15 size="2" /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['textfont'] ?></div>
    <div class="field"><input type="text" name="fnew" maxlength=40 pattern="[^\\;\{\}\(\)]*" /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['textbigsize'] ?></div>
    <div class="field"><input type="text" name="fsizenew" size="4" maxlength=40" /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['textboardlogo'] ?></div>
    <div class="field"><input type="text" name="boardlogonew" value="logo.gif" maxlength=128 /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['imgdir'] ?></div>
    <div class="field"><input type="text" name="imgdirnew" value="images/new" maxlength=120 /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['imgdiradm'] ?></div>
    <div class="field"><input type="text" name="admdirnew" value="images/admin" maxlength=120 /></div>
   </div>
   <div class="row">
    <div class="label"><?= $lang['smdir'] ?></div>
    <div class="field"><input type="text" name="smdirnew" value="images/smilies" maxlength=120 /></div>
   </div>
   <div class="row">
    <div class="field span submit"><input class="submit" type="submit" value="<?= $lang['textsubmitchanges'] ?>" /><input type="hidden" name="newtheme" value="true" /></div>
   </div>
  </div>
 </div>
</form>
