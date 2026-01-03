 <?php if (empty($data)) : ?>
     <tr>
         <td colspan="11" class="p-2 text-center bg-gray-100"> No data available in table.</td>
     </tr>
 <?php else : ?>
     <?php foreach ($data as $item) : ?>
         <tr class="border border-gray-200 odd:bg-white even:bg-gray-100">
             <td class="text-center p-3"><?= $item['id'] ?></td>
             <td class="text-center p-3"><?= ucfirst($item['invoice_for']) ?></td>
             <td class="text-center p-3"><?= $item['issued_by'] ?></td>
             <td class="text-center p-3"><?= $item['heading'] ?></td>
             <td class="text-center p-3"><?= $item['particulars'] ?></td>
             <td class="text-center p-3"><?= $item['date'] ?></td>
             <td class="text-center p-3"><?= $item['amount'] ?></td>
             <td class="text-center p-3"><?= $item['payment_id'] ?></td>
             <td class="text-center p-3"><?= $item['status'] ?></td>
             <td class="text-center p-3"><?= $item['refund'] ?></td>
         </tr>
     <?php endforeach ?>
 <?php endif ?>