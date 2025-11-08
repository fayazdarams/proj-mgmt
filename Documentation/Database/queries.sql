
-- query to create report for opening balance and ledger records  --
select a.id,CURRENT_DATE date, " " typ , "" TransactionId,""Particulars,""Narration,
openingBalanceCr Credit ,openingBalanceDr debit from accounts a where id=51
union
select * from account_ledger;

-- query to create report for Item Ledger
select a.*,IFNULL(b.name,'unknown')as itemName  from
item_ledger a left join items b
on  a.itemid=b.id ;


Future views

create or replace view receipts_sequence as select `a`.`accountId` AS `accountid`,concat(date_format(curdate(),'%Y%m%d'),lpad(`b`.`id`,5,0),lpad(`a`.`accountId`,5,0),lpad(max(substr(`a`.`vchrNo`,19)) + 1,2,0)) AS `vchrNo` from (`test`.`receipts` `a` join `test`.`auth` `b`) where date_format(`a`.`entryDate`,'%Y%m%d') = curdate() group by `a`.`accountId`;

create or replace view receipts_series as select `a`.`accountId` AS `accountid`,concat(date_format(curdate(),'%Y%m%d'),lpad(`b`.`id`,5,0),lpad(`a`.`accountId`,5,0),lpad(max(substr(`a`.`vchrNo`,19)) + 1,2,0)) AS `vchrNo` from (`test`.`receipts` `a` join `test`.`auth` `b`) where date_format(`a`.`entryDate`,'%Y%m%d') = curdate() group by `a`.`accountId`;






 -- Get the definiton of the view --
SELECT  concat('create or replace view ', table_name , ' as ' , VIEW_DEFINITION,';' ) as viewCreation
    FROM    INFORMATION_SCHEMA.VIEWS
    WHERE   TABLE_SCHEMA    = 'CQJKGZNZ_BILL' 
    order by table_name



-- Drop all views at once

SELECT  concat('drop view ', table_name,';' ) as dropview
    FROM    INFORMATION_SCHEMA.VIEWS
    WHERE   TABLE_SCHEMA    = 'CQJKGZNZ_BILL'
    order by table_name;


SELECT  view_definition
    FROM    INFORMATION_SCHEMA.VIEWS
    WHERE   TABLE_SCHEMA    = 'CQJKGZNZ_BILL' 
    and table_name='ACCOUNT_LEDGER' 
    order by table_name;



-- Display tables/views and column Definitions
select tab.table_schema as database_schema,
    tab.table_name as table_name,
    tab.table_type as table_type,
    col.ordinal_position as column_id,
    col.column_name as column_name,
    col.data_type as data_type,
    case when col.numeric_precision is not null
        then col.numeric_precision
        else col.character_maximum_length end as max_length,
    case when col.datetime_precision is not null
        then col.datetime_precision
        when col.numeric_scale is not null
        then col.numeric_scale
            else 0 end as 'precision'
from information_schema.tables as tab
    inner join information_schema.columns as col
        on col.table_schema = tab.table_schema
        and col.table_name = tab.table_name
where upper(tab.table_type) IN( 'BASE TABLE','VIEW')
            and upper(tab.table_schema) = 'TEST' 
order by tab.table_type,tab.table_name, col.ordinal_position;




 -- Break on table
select 
   ( CASE WHEN @prev_table_type != tab.table_type THEN @prev_table_type := tab.table_type ELSE '' END ) AS table_type  ,
      ( CASE WHEN @prev_table_name != tab.table_name THEN @prev_table_name := tab.table_name ELSE '' END ) AS table_name  ,
    col.ordinal_position as column_id,
    col.column_name as column_name,
    col.data_type as data_type,
    case when col.numeric_precision is not null
        then col.numeric_precision
        else col.character_maximum_length end as max_length,
    case when col.datetime_precision is not null
        then col.datetime_precision
        when col.numeric_scale is not null
        then col.numeric_scale
            else 0 end as 'precision'
from information_schema.tables as tab 
    inner join information_schema.columns as col
        on col.table_schema = tab.table_schema
        and col.table_name = tab.table_name , 
        ( SELECT @prev_table_type := '' ) AS init1,
         ( SELECT @prev_table_name := '' ) AS init2
          where upper(tab.table_type) IN( 'BASE TABLE','VIEW')
            and upper(tab.table_schema) = 'TEST' 
order by tab.table_type,tab.table_name, col.ordinal_position;


-- Display data on days with time interval


SELECT
     dayname(dateTimestamp) AS Day,
       HOUR(dateTimestamp) ,
      ( HOUR(dateTimestamp) div 2 ) Hour,
     
   COUNT(*) numberOfcustomers , sum(amount) totAmount , sum(discount) totDiscount, sum(taxAmount) totTax,
   sum(retAmount)totRet
FROM
   sales
        WHERE    dateTimestamp BETWEEN '2021-08-23' AND '2021-08-29' 
     GROUP BY   Day, HOUR(dateTimestamp) div 2 
ORDER BY (
    CASE DAYOFWEEK(dateTimestamp)
    WHEN 1 THEN 7 ELSE DAYOFWEEK(dateTimestamp)
    END
), hour



SELECT
   dayname(dateTimestamp) AS Day,
   CONCAT(Hour, ':00-', Hour+1, ':00') AS hour,
   COUNT(*) numberOfcustomers , sum(amount) totAmount , sum(discount) totDiscount, sum(taxAmount) totTax,
   sum(retAmount)totRet
FROM
   sales
   RIGHT JOIN
      (
         SELECT  0 AS hour
         UNION ALL SELECT  1 UNION ALL SELECT  2 UNION ALL SELECT  3
         UNION ALL SELECT  4 UNION ALL SELECT  5 UNION ALL SELECT  6
         UNION ALL SELECT  7 UNION ALL SELECT  8 UNION ALL SELECT  9
         UNION ALL SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 12
         UNION ALL SELECT 13 UNION ALL SELECT 14 UNION ALL SELECT 15
         UNION ALL SELECT 16 UNION ALL SELECT 17 UNION ALL SELECT 18
         UNION ALL SELECT 19 UNION ALL SELECT 20 UNION ALL SELECT 21
         UNION ALL SELECT 22 UNION ALL SELECT 23
      )
      AS allHours
      ON HOUR(dateTimestamp) = hour
      WHERE    dateTimestamp BETWEEN '2021-08-23' AND '2021-08-29' 
     GROUP BY   Day,Hour
ORDER BY (
    CASE DAYOFWEEK(dateTimestamp)
    WHEN 1 THEN 7 ELSE DAYOFWEEK(dateTimestamp)
    END
), hour


--- following query is the working example on drwebhost ---

SELECT
    WEEKDAY(dateTimestamp) + 1 AS Day,
          CONCAT( ( HOUR(dateTimestamp) div 2 )*2, ':00-', ( HOUR(dateTimestamp) div 2 )*2 + 2,':00') AS Hour,
     COUNT(*) numberOfcustomers 
FROM
   sales
        WHERE    date_format(dateTimestamp,'%Y-%m-%d') BETWEEN '2021-11-15'  AND '2021-11-21'
     GROUP BY   Day, Hour
ORDER BY day,hour



