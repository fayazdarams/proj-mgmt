
-- Update Sales new Columns
-- update sales   set salesAmount =
-- (select sum(quantity*overridenAmount) from sales_detail where transactionId= sales.id
-- and type=1
-- group by transactionId
-- )


-- Newest view to cater to Sale/Purchase/Return
CREATE OR REPLACE VIEW  account_ledger AS
	SELECT
        ACCOUNTID AS accountId,
        DATETIMESTAMP AS date,
        'Sale' AS type,
        ID AS vchrNo, 
        'Sales' AS particulars,
        ' ' AS narration,
        CASE
            WHEN  ( AMOUNT - DISCOUNT + TAXAMOUNT - RETAMOUNT ) >= 0 
                THEN  ( AMOUNT - DISCOUNT + TAXAMOUNT - RETAMOUNT )
                ELSE 0
            END AS debit,
        CASE
            WHEN ( AMOUNT - DISCOUNT + TAXAMOUNT - RETAMOUNT ) < 0
                THEN  ABS( ( AMOUNT - DISCOUNT + TAXAMOUNT - RETAMOUNT ) )
                ELSE 0
            END AS credit
	FROM sales 
	UNION 
	SELECT 
    	ACCOUNTID AS accountId,
		DATETIMESTAMP AS date, 'Purc'  AS type, ID AS vchrNo, 'Purchase' AS particulars, ' ' AS narration,
        CASE
            WHEN  ( AMOUNT - DISCOUNT + TAXAMOUNT - RETAMOUNT ) < 0 
                THEN  ABS( ( AMOUNT - DISCOUNT + TAXAMOUNT - RETAMOUNT ) )
                ELSE 0
            END AS debit,
        CASE
            WHEN ( AMOUNT - DISCOUNT + TAXAMOUNT - RETAMOUNT ) >= 0
                THEN  ( AMOUNT - DISCOUNT + TAXAMOUNT - RETAMOUNT )
                ELSE 0
            END AS credit
	FROM purchase 
	UNION
	SELECT
        ACCOUNTID AS accountId,
        TRANSACTIONDATE AS date,
        'Rcpt' AS type,
        ID AS vchrNo,
        CASE 
            WHEN (MODE = 0) THEN 'Cash' 
            WHEN (MODE = 1) THEN 'Bank' 
            WHEN (MODE = 2) THEN 'Cheque' 
            WHEN (MODE = 3) THEN 'Waive Off' 
         END AS particulars,
         IFNULL(REMARKS,'') AS narration,
         ' ' AS debit,
         AMOUNT AS credit 
	FROM receipts 
	UNION 
		SELECT 
        ACCOUNTID AS accountId,
        TRANSACTIONDATE AS date,
        'Pymt' AS type,
        ID AS vchrNo,
        CASE 
        	WHEN (MODE = 0) THEN 'Cash'
            WHEN (MODE = 1) THEN 'Bank' 
            WHEN (MODE = 2) THEN 'Cheque' 
            WHEN (MODE = 3) THEN 'Waive Off' 
            END AS particulars,
            IFNULL(REMARKS,'') AS narration,
            AMOUNT AS `debit`,
            ' ' AS `credit`
	FROM payments ;





create or replace view transactions AS 
select accountId AS accountid,dateTimestamp AS date,'Sale' AS type,id AS vchrNo,TRUNCATE(AMOUNT - DISCOUNT + TAXAMOUNT - RETAMOUNT ,2) AS amount,' ' AS narration from sales  
union 
select accountId AS accountid,dateTimestamp AS date,'Purc' AS type,id AS vchrNo,TRUNCATE(AMOUNT - DISCOUNT + TAXAMOUNT - RETAMOUNT ,2) AS amount,' ' AS narration from purchase  
union
select `a`.`accountId` AS `accountid`,`a`.`transactionDate` AS `date`,'Rcpt' AS `type`,`a`.`id` AS `vchrNo`,TRUNCATE(`a`.`amount`,2) AS `amount`,remarks AS narration from `receipts` `a` 
 union
 select `a`.`accountId` AS `accountid`,`a`.`transactionDate` AS `date`,'Pymt' AS `type`,`a`.`id` AS `vchrNo`,TRUNCATE(`a`.`amount`,2) AS `amount`,remarks AS narration from `payments` `a` ;


-- New view to cater to Sale/Purchase/Return
create or replace view`item_ledger` AS 
select `a`.`dateTimestamp` AS `date`,'Sale' AS `type`,`a`.`id` AS `vchrNo`,`a`.`accountId` AS `accountId`,ifnull(`b`.`itemId`,'?') AS `itemId`,
sum((
    CASE
    	WHEN type = 1 THEN `b`.`quantity`
    	ELSE 0
    END 
    ))AS quantityOut,
sum((
    CASE
    	WHEN type = 2 THEN `b`.`quantity`
    	ELSE 0
    END 
    ))AS quantityIn
from (`sales` `a` left join `sales_detail` `b` on((`a`.`id` = `b`.`transactionId`)))
group by `a`.`id`,`a`.`accountId`,`b`.`itemId`,`a`.`dateTimestamp`
union
select `a`.`dateTimestamp` AS `date`,'Purc' AS `type`,`a`.`id` AS `vchrNo`,`a`.`accountId` AS `accountId`,ifnull(`b`.`itemId`,'?') AS `itemId`,
sum((
    CASE
    	WHEN type = 2 THEN `b`.`quantity`
    	ELSE 0
    END 
    ))AS quantityOut,
sum((
    CASE
    	WHEN type = 1 THEN `b`.`quantity`
    	ELSE 0
    END 
    ))AS quantityIn
from (`purchase` `a` left join `purchase_detail` `b` on((`a`.`id` = `b`.`transactionId`)))
group by `a`.`id`,`a`.`accountId`,`b`.`itemId`,`a`.`dateTimestamp` ;


-- Last payment View ----
create or replace view `lastpayment` AS select `x`.`accountId` AS `accountId`,`x`.`transactionDate` AS `transactionDate`,sum(`x`.`amount`) AS `amount` from `receipts` `x` where (`x`.`transactionDate` = (select max(`y`.`transactionDate`) from `receipts` `y` where (`x`.`accountId` = `y`.`accountId`))) group by `x`.`accountId`,`x`.`transactionDate` order by `x`.`accountId`,`x`.`transactionDate` ;
















