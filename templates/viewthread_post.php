<tr bgcolor="<?= $thisbg ?>">
<td rowspan="3" valign="top" class="tablerow" style="width: 18%;">
<font class="mediumtxt"><strong><?= $profilelink ?></strong></font>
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
<?php if (! empty($edit_src)) { ?>
 <a href="<?= $full_url ?>post.php?action=edit&amp;fid=<?= $fid ?>&amp;tid=<?= $tid ?>&amp;pid=<?= $pid ?>" title="<?= $lang['alteditpost'] ?>"><img <?= $edit_src ?> border="0" alt="<?= $lang['alteditpost'] ?>" /></a>
<?php } ?>
<?php if (! empty($quote_src)) { ?>
 <a href="<?= $full_url ?>post.php?action=reply&amp;tid=<?= $tid ?>&amp;repquote=<?= $pid ?>" title="<?= $lang['altquote'] ?>"><img <?= $quote_src ?> border="0" alt="<?= $lang['altquote'] ?>" /></a>
<?php } ?>
<?php if (! empty($report_src)) { ?>
 <a href="<?= $full_url ?>vtmisc.php?action=report&amp;fid=<?= $fid ?>&amp;tid=<?= $tid ?>&amp;pid=<?= $pid ?>" title="<?= $lang['altreportpost'] ?>"><img <?= $report_src ?> border="0" alt="<?= $lang['altreportpost'] ?>" /></a>
<?php } ?>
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
<?php if (! empty($profile_src) && ! empty($profileURL)) { ?>
 <a href="<?= $profileURL ?>" title="<?= $lang['altviewprofile'] ?>"><img <?= $profile_src ?> border="0" alt="<?= $lang['altviewprofile'] ?>" /></a>
<?php } ?>
<?php if (! empty($site_src) && ! empty($memberSiteURL)) { ?>
 <a href="<?= $memberSiteURL ?>" onclick="window.open(this.href); return false;" title="<?= $lang['altvisitsite'] ?>"><img <?= $site_src ?> border="0" alt="<?= $lang['altvisitsite'] ?>" /></a>
<?php } ?>
<?php if (! empty($encodename)) { ?>
<?php   if (! empty($find_src)) { ?>
 <a href="<?= $full_url ?>search.php?srchuname=<?= $encodename ?>&amp;searchsubmit=a&amp;f=all&amp;srchfrom=0" title="<?= $lang['altfindposts'] ?>"><img <?= $find_src ?> border="0" alt="<?= $lang['altfindposts'] ?>" /></a>
<?php   } ?>
<?php   if (! empty($u2u_src)) { ?>
 <a href="<?= $full_url ?>u2u.php?action=send&amp;username=<?= $encodename ?>" onclick="Popup(this.href, 'Window', 700, 500); return false;" title="<?= $lang['altu2umember'] ?>"><img <?= $find_src ?> border="0" alt="<?= $lang['altu2umember'] ?>" /></a>
<?php   } ?>
<?php } ?>
</td>
<td align="right">
<?php if (! empty($ip_src)) { ?>
 <a href="<?= $full_url ?>topicadmin.php?action=getip&amp;fid=<?= $fid ?>&amp;tid=<?= $tid ?>&amp;pid=<?= $pid ?>" title="<?= $lang['altgetip'] ?>"><img <?= $ip_src ?> border="0" alt="<?= $lang['altgetip'] ?>" /></a>
<?php } ?>
</td>
</tr>
</table>
</td>
</tr>
