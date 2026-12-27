<tr bgcolor="<?= $thisbg ?>">
<td rowspan="3" valign="top" class="tablerow" style="width: 18%;">
<font class="mediumtxt"><strong><?= $usernameLink ?></strong></font>
<br />
<div class="smalltxt"><a name="pid<?= $pid ?>"></a>
<?= $showtitle ?>
<?= $stars ?>
<br />
<div align="center">
<?= $rankAvatar ?>
</div>
<hr />
<div align="center">
<?= $avatar ?>
</div>
<br />
<br />
<?= $lang['textposts'] ?> <?= $postnum ?>
<br />
<?= $lang['textregistered'] ?> <?= $tharegdate ?>
<?= $location ?>
<br />
<?= $onlinenow ?>
<br />
<br />
<?= $mood ?>
</div>
<br />
</td>
<td valign="top" class="tablerow" style="height: 30px; width: 82%;">
<table border="0" cellspacing="0" cellpadding="0" width="100%">
<tr>
<td class="smalltxt" valign="top"><?= $icon ?> <a href="<?= $postURL ?>" title="<?= $linktitle ?>" rel="nofollow"><?= $poston ?></a></td>
<td class="smalltxt" align="right" valign="top">
 <?= $editLink, "\n" ?>
 <?= $quoteLink, "\n" ?>
 <?= $reportLink, "\n" ?>
</td>
</tr>
</table>
</td>
</tr>
<tr bgcolor="<?= $thisbg ?>">
<td class="tablerow" valign="top" style="height: 80px; width: 82%" >
<font class="subject">
<strong><?= $subject ?></strong>
</font>
<br />
<br />
<div class="mediumtxt"><?= $message ?></div>
</td>
</tr>
<tr bgcolor="<?= $thisbg ?>">
<td class="tablerow" valign="bottom" style="height: 20px; width: 82%;">
<table border="0" cellspacing="0" cellpadding="0" width="100%">
<tr>
<td class="smalltxt">
 <?= $profileLink, "\n" ?>
 <?= $memberSiteLink, "\n" ?>
 <?= $findLink, "\n" ?>
 <?= $u2uLink, "\n" ?>
</td>
<td align="right">
 <?= $ipLink, "\n" ?>
</td>
</tr>
</table>
</td>
</tr>
