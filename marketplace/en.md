# OCN: Promotion timer

## Short description

Show shoppers how much time is left before a promotion ends.

## Description

The countdown disappears at the deadline. Add an HTTPS link to let shoppers open the offer terms from the title. Set prices, discounts and their end dates separately on product pages.

Requires OpenCart 4.1.0.4 and PHP 8.1 or later. Upload `ocn_timer.ocmod.zip` through **Extensions → Installer**. Install the extension under **Modules**, then open **OCN → Promotion timer**.

Enter a title and the deadline in UTC. For an offer ending at 18:00 in UTC+3, enter 15:00 UTC on the same day. Enable the module and add the timer to the home layout.

> You use this software at your own risk. The author accepts no liability whatsoever.
>
> An incorrect time zone can make the countdown disagree with the price. Check the actual price before and after the deadline. Restoring settings may overwrite current values. Keep an independent backup of files and the database. Test on a staging store first. Apply changes to a live store only if you understand the consequences.

[Documentation in Russian](https://opencart.name/projects/ai-simple/modules/timer) · [GitHub](https://github.com/ruOpenCart/ocn-timer)
