# main.py
from datetime import datetime
import music_queries as mq


def print_menu():
    print("====================================")
    print("  [음반 구매 및 관리 프로그램] ")
    print("====================================")
    print(" 1. 전체 고객 목록 조회")
    print(" 2. 전체 음반 목록 조회")
    print(" 3. 전체 배송 정보 조회")
    print(" 4. 전체 주문 내역 조회 (4개 테이블 조인)")
    print(" 5. 고객 ID로 주문 내역 조회")
    print(" 6. 주문 추가")
    print(" 7. 배송 상태 변경")
    print(" 8. 주문 삭제")
    print(" 0. 종료")
    print("====================================")


def input_int(prompt):
    """정수 입력용 헬퍼 함수 (잘못 입력하면 다시 요청)"""
    while True:
        s = input(prompt)
        try:
            return int(s)
        except ValueError:
            print("정수를 입력하세요.")


def main():
    while True:
        print_menu()
        choice = input("메뉴 선택: ").strip()

        if choice == "1":
            mq.show_all_customers()

        elif choice == "2":
            mq.show_all_music()

        elif choice == "3":
            mq.show_all_shipping()

        elif choice == "4":
            mq.show_all_orders()

        elif choice == "5":
            cusid = input("조회할 고객 ID를 입력하세요 (예: ymsong): ").strip()
            if cusid:
                mq.show_orders_by_cusid(cusid)
            else:
                print("고객 ID를 입력하지 않았습니다.\n")

        elif choice == "6":
            print("\n[주문 추가]")
            print("먼저 고객/음반/배송 번호를 확인하세요.")
            mq.show_all_customers()
            mq.show_all_music()
            mq.show_all_shipping()

            cusnum = input_int("고객 번호(CusNum)를 입력: ")
            munum = input_int("음반 번호(MuNum)를 입력: ")
            shipnum = input_int("배송 번호(ShipNum)를 입력: ")

            date_str = input("주문 날짜를 입력(YYYY-MM-DD, 비우면 오늘 날짜): ").strip()
            if date_str:
                try:
                    order_date = datetime.strptime(date_str, "%Y-%m-%d").date()
                except ValueError:
                    print("날짜 형식이 잘못되었습니다. 오늘 날짜로 처리합니다.")
                    order_date = None
            else:
                order_date = None

            mq.insert_order(cusnum, munum, shipnum, order_date)

        elif choice == "7":
            print("\n[배송 상태 변경]")
            mq.show_all_shipping()
            shipnum = input_int("상태를 변경할 배송 번호(ShipNum)를 입력: ")
            new_status = input("새로운 배송 상태를 입력 (예: 배송준비/배송중/배송완료/배송지연): ").strip()
            if new_status:
                mq.update_shipping_status(shipnum, new_status)
            else:
                print("상태를 입력하지 않았습니다.\n")

        elif choice == "8":
            print("\n[주문 삭제]")
            mq.show_all_orders()
            salenum = input_int("삭제할 주문 번호(SaleNum)를 입력: ")
            mq.delete_order(salenum)

        elif choice == "0":
            print("프로그램을 종료합니다.")
            break

        else:
            print("잘못된 선택입니다. 0~8 중에서 선택하세요.\n")


if __name__ == "__main__":
    main()
