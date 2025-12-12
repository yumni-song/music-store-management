# music_queries.py
from datetime import date
from db_config import get_connection


def show_all_customers():
    """고객 목록 전체 조회"""
    conn = get_connection()
    cur = conn.cursor()

    cur.execute("""
        SELECT CusNum, CusName, CusID
        FROM customer
        ORDER BY CusNum;
    """)
    rows = cur.fetchall()

    print("\n[고객 목록]")
    print("CusNum | CusName | CusID")
    print("-" * 30)
    for (cusnum, name, cusid) in rows:
        print(f"{cusnum:6} | {name:7} | {cusid}")
    print()

    cur.close()
    conn.close()


def show_all_music():
    """음반 목록 전체 조회"""
    conn = get_connection()
    cur = conn.cursor()

    cur.execute("""
        SELECT MuNum, MuName, Artist, Price, MuCompany
        FROM musicinfo
        ORDER BY MuNum;
    """)
    rows = cur.fetchall()

    print("\n[음반 목록]")
    print("MuNum | MuName                         | Artist          | Price | Company")
    print("-" * 80)
    for (munum, name, artist, price, company) in rows:
        print(f"{munum:5} | {name:30} | {artist:14} | {price:5} | {company}")
    print()

    cur.close()
    conn.close()


def show_all_shipping():
    """배송 정보 전체 조회"""
    conn = get_connection()
    cur = conn.cursor()

    cur.execute("""
        SELECT ShipNum, ShipCompany, Status
        FROM shipping
        ORDER BY ShipNum;
    """)
    rows = cur.fetchall()

    print("\n[배송 정보]")
    print("ShipNum | ShipCompany   | Status")
    print("-" * 40)
    for (shipnum, company, status) in rows:
        print(f"{shipnum:7} | {company:12} | {status}")
    print()

    cur.close()
    conn.close()


def show_all_orders():
    """4개 테이블 조인해서 전체 주문 내역 조회"""
    conn = get_connection()
    cur = conn.cursor()

    query = """
    SELECT
        s.SaleNum,
        c.CusName,
        m.MuName,
        m.Artist,
        m.Price,
        sh.ShipCompany,
        sh.Status,
        s.Date
    FROM sales s
    JOIN customer  c  ON s.CusNum  = c.CusNum
    JOIN musicinfo m  ON s.MuNum   = m.MuNum
    JOIN shipping  sh ON s.ShipNum = sh.ShipNum
    ORDER BY s.Date;
    """
    cur.execute(query)
    rows = cur.fetchall()

    print("\n[주문 내역 (4개 테이블 조인)]")
    print("Sale | 고객명 | 음반명                         | 아티스트        | 가격 | 택배사      | 상태     | 날짜")
    print("-" * 110)
    for (salenum, cusname, muname, artist, price, shipcompany, status, d) in rows:
        print(f"{salenum:4} | {cusname:3} | {muname:30} | {artist:12} | "
            f"{price:5} | {shipcompany:10} | {status:7} | {d}")
    print()

    cur.close()
    conn.close()


def show_orders_by_cusid(cusid: str):
    """특정 고객 ID로 주문 내역 조회"""
    conn = get_connection()
    cur = conn.cursor()

    query = """
    SELECT
        s.SaleNum,
        c.CusName,
        m.MuName,
        m.Artist,
        m.Price,
        sh.ShipCompany,
        sh.Status,
        s.Date
    FROM sales s
    JOIN customer  c  ON s.CusNum  = c.CusNum
    JOIN musicinfo m  ON s.MuNum   = m.MuNum
    JOIN shipping  sh ON s.ShipNum = sh.ShipNum
    WHERE c.CusID = %s
    ORDER BY s.Date;
    """
    cur.execute(query, (cusid,))
    rows = cur.fetchall()

    print(f"\n[고객 ID = {cusid} 주문 내역]")
    if not rows:
        print("해당 고객의 주문 내역이 없습니다.\n")
    else:
        print("Sale | 고객명 | 음반명                         | 아티스트        | 가격 | 택배사      | 상태     | 날짜")
        print("-" * 110)
        for (salenum, cusname, muname, artist, price, shipcompany, status, d) in rows:
            print(f"{salenum:4} | {cusname:3} | {muname:30} | {artist:12} | "
                f"{price:5} | {shipcompany:10} | {status:7} | {d}")
        print()

    cur.close()
    conn.close()


def insert_order(cusnum: int, munum: int, shipnum: int, order_date=None):
    """주문 한 건 추가"""
    if order_date is None:
        order_date = date.today()

    conn = get_connection()
    cur = conn.cursor()

    query = """
        INSERT INTO sales (CusNum, MuNum, Date, ShipNum)
        VALUES (%s, %s, %s, %s);
    """
    cur.execute(query, (cusnum, munum, order_date, shipnum))
    conn.commit()

    print(f"\n[주문 등록 완료] CusNum={cusnum}, MuNum={munum}, ShipNum={shipnum}, Date={order_date}\n")

    cur.close()
    conn.close()


def update_shipping_status(shipnum: int, new_status: str):
    """배송 상태(Status) 변경"""
    conn = get_connection()
    cur = conn.cursor()

    query = """
        UPDATE shipping
        SET Status = %s
        WHERE ShipNum = %s;
    """
    cur.execute(query, (new_status, shipnum))
    conn.commit()

    if cur.rowcount == 0:
        print(f"\n[변경 실패] ShipNum={shipnum} 에 해당하는 배송 정보가 없습니다.\n")
    else:
        print(f"\n[배송 상태 변경 완료] ShipNum={shipnum}, Status='{new_status}'\n")

    cur.close()
    conn.close()


def delete_order(salenum: int):
    """주문 취소(삭제)"""
    conn = get_connection()
    cur = conn.cursor()

    query = "DELETE FROM sales WHERE SaleNum = %s;"
    cur.execute(query, (salenum,))
    conn.commit()

    if cur.rowcount == 0:
        print(f"\n[삭제 실패] SaleNum={salenum} 에 해당하는 주문이 없습니다.\n")
    else:
        print(f"\n[주문 삭제 완료] SaleNum={salenum}\n")

    cur.close()
    conn.close()
